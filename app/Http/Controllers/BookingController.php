<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Payment;
use App\Models\Promotion;
use App\Models\Tour;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;

class BookingController extends Controller
{
    // Hiển thị form đặt tour
    public function create($tourId)
    {
        $tour = Tour::findOrFail($tourId);
        return view('bookings.create', compact('tour'));
    }

    // Kiểm tra mã giảm giá (AJAX gọi khi thành viên bấm "Áp dụng")
    public function checkPromotion(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50',
            'tour_id' => 'required|exists:tours,id',
            'adults_count' => 'required|integer|min:1|max:50',
            'children_count' => 'nullable|integer|min:0|max:50',
        ]);

        $code = strtoupper(trim($request->code));
        $tour = Tour::findOrFail($request->tour_id);
        $adults = max(1, (int) $request->adults_count);
        $children = max(0, (int) ($request->children_count ?? 0));

        $adultPrice = (float) ($tour->price_adult ?? $tour->adult_price ?? $tour->price ?? 0);
        $childPrice = (float) ($tour->price_child ?? $tour->child_price ?? ($adultPrice * 0.5));
        $subtotal = ($adults * $adultPrice) + ($children * $childPrice);

        $resolved = $this->resolvePromotion($code, $subtotal, false);

        if (!$resolved['valid']) {
            return response()->json([
                'valid' => false,
                'message' => $resolved['message'],
            ], $resolved['status']);
        }

        $discountAmount = $resolved['discount_amount'];
        $finalTotal = max(0, $subtotal - $discountAmount);

        return response()->json([
            'valid' => true,
            'code' => $resolved['promotion']->code,
            'discount_amount' => $discountAmount,
            'final_total' => $finalTotal,
            'message' => $resolved['message'],
        ]);
    }

    // Lưu đơn đặt tour (hỗ trợ cả khách chưa đăng nhập & thành viên có Voucher)
    public function store(Request $request, $tourId = null)
    {
        $request->merge([
            'tour_id' => $tourId ?? $request->input('tour_id'),
            'departure_date' => $request->input('departure_date') ?? $request->input('start_date') ?? $request->input('date'),
            'payment_method' => strtolower((string) $request->input('payment_method')),
        ]);

        $validated = $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'required|email|max:255',
            'departure_date' => 'nullable|date|after_or_equal:today',
            'adults_count' => 'required|integer|min:1|max:50',
            'children_count' => 'nullable|integer|min:0|max:50',
            'promo_code' => 'nullable|string|max:50',
            'payment_method' => 'required|in:bank_transfer,cod,vnpay',
            'note' => 'nullable|string|max:500',
        ], [
            'tour_id.required' => 'Không xác định được tour cần đặt.',
            'tour_id.exists' => 'Tour bạn chọn không tồn tại.',
            'customer_name.required' => 'Vui lòng nhập họ tên người đặt.',
            'customer_phone.required' => 'Vui lòng nhập số điện thoại liên hệ.',
            'customer_email.required' => 'Vui lòng nhập email nhận vé điện tử.',
            'customer_email.email' => 'Địa chỉ email không đúng định dạng.',
            'departure_date.date' => 'Ngày khởi hành không hợp lệ.',
            'departure_date.after_or_equal' => 'Ngày khởi hành phải từ hôm nay trở đi.',
            'adults_count.required' => 'Vui lòng nhập số lượng người lớn.',
            'adults_count.min' => 'Cần ít nhất 1 hành khách người lớn.',
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.in' => 'Phương thức thanh toán đã chọn không hợp lệ.',
        ]);

        $tour = Tour::findOrFail($validated['tour_id']);

        $departureDate = $validated['departure_date']
            ?? $tour->departure_date
            ?? $tour->start_date
            ?? now()->addDays(3)->format('Y-m-d');

        $adults = (int) $validated['adults_count'];
        $children = (int) ($validated['children_count'] ?? 0);

        $adultPrice = (float) ($tour->price_adult ?? $tour->adult_price ?? $tour->price ?? 0);
        $childPrice = (float) ($tour->price_child ?? $tour->child_price ?? ($adultPrice * 0.5));

        $subtotalPrice = ($adults * $adultPrice) + ($children * $childPrice);

        // Chỉ thành viên đã đăng nhập mới được áp dụng mã giảm giá (Voucher)
        $promoCodeInput = Auth::check()
            ? strtoupper(trim((string) ($validated['promo_code'] ?? '')))
            : '';

        $bookingCode = 'BK-' . now()->format('Ymd') . '-' . random_int(1000, 9999);

        $result = DB::transaction(function () use ($validated, $tour, $departureDate, $adults, $children, $adultPrice, $childPrice, $subtotalPrice, $bookingCode, $promoCodeInput) {
            $promo = null;
            $discountAmount = 0;

            if ($promoCodeInput !== '') {
                $resolved = $this->resolvePromotion($promoCodeInput, $subtotalPrice, true);
                if (!$resolved['valid']) {
                    return ['error' => $resolved['message']];
                }

                $promo = $resolved['promotion'];
                $discountAmount = $resolved['discount_amount'];
            }

            $totalPrice = max(0, $subtotalPrice - $discountAmount);

            $bookingColumns = Schema::getColumnListing('bookings');
            $bookingData = [
                'user_id' => Auth::id(), // Khách không đăng nhập sẽ lưu NULL
                'booking_code' => $bookingCode,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_email' => $validated['customer_email'],
                'subtotal_price' => $subtotalPrice,
                'discount_amount' => $discountAmount,
                'total_price' => $totalPrice,
                'status' => 'pending',
                'note' => $validated['note'] ?? null,
            ];

            if ($promo) {
                if (in_array('promotion_id', $bookingColumns)) {
                    $bookingData['promotion_id'] = $promo->id;
                }
                if (in_array('promo_code', $bookingColumns)) {
                    $bookingData['promo_code'] = $promo->code;
                }
                if (in_array('promotion_code', $bookingColumns)) {
                    $bookingData['promotion_code'] = $promo->code;
                }
            }

            $booking = Booking::forceCreate($bookingData);

            // Lưu chi tiết đặt tour khớp đầy đủ các cột giá trong booking_details
            $detailColumns = Schema::getColumnListing('booking_details');
            $detailData = [
                'booking_id' => $booking->id,
                'tour_id' => $tour->id,
                'departure_date' => $departureDate,
                'adults_count' => $adults,
                'children_count' => $children,
            ];

            if (in_array('unit_price_adult', $detailColumns)) {
                $detailData['unit_price_adult'] = $adultPrice;
            }
            if (in_array('unit_price_child', $detailColumns)) {
                $detailData['unit_price_child'] = $childPrice;
            }
            if (in_array('total_item_price', $detailColumns)) {
                $detailData['total_item_price'] = $totalPrice;
            }
            if (in_array('price', $detailColumns)) {
                $detailData['price'] = $totalPrice;
            }
            if (in_array('subtotal', $detailColumns)) {
                $detailData['subtotal'] = $subtotalPrice;
            }
            if (in_array('total_price', $detailColumns)) {
                $detailData['total_price'] = $totalPrice;
            }

            BookingDetail::forceCreate($detailData);

            // Lưu thông tin thanh toán khớp cột của bảng payments
            $paymentColumns = Schema::getColumnListing('payments');
            $paymentData = [
                'booking_id' => $booking->id,
                'method' => $validated['payment_method'],
                'payment_status' => 'unpaid',
            ];
            if (in_array('amount', $paymentColumns)) {
                $paymentData['amount'] = $totalPrice;
            }

            Payment::forceCreate($paymentData);

            if ($promo) {
                $promo->increment('used_count');
            }

            return [
                'booking' => $booking,
                'discount_amount' => $discountAmount,
            ];
        });

        if (isset($result['error'])) {
            return back()
                ->withInput()
                ->withErrors(['promo_code' => $result['error']])
                ->with('error', $result['error']);
        }

        $discountNote = $result['discount_amount'] > 0
            ? ' (đã giảm ' . number_format($result['discount_amount']) . 'đ)'
            : '';

        if (Auth::check()) {
            return redirect()->route('bookings.history')
                ->with('success', 'Đặt tour thành công! Mã đơn của bạn là #' . $bookingCode . $discountNote);
        }

        return redirect()->to(URL::signedRoute('bookings.guest.show', ['booking' => $result['booking']->id]))
            ->with('success', 'Đặt tour nhanh thành công! Vui lòng lưu lại mã đơn #' . $bookingCode);
    }

    // Danh sách đơn đặt của thành viên đã đăng nhập
    public function history()
    {
        $bookings = Booking::with(['details.tour', 'payment'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('bookings.history', compact('bookings'));
    }

    // Trang xác nhận đơn cho khách không đăng nhập (bảo vệ bằng signed URL)
    public function guestShow($id)
    {
        $booking = Booking::with(['details.tour', 'payment'])->findOrFail($id);
        return view('bookings.guest_success', compact('booking'));
    }

    // Hủy đơn đặt (chỉ áp dụng khi đơn đang chờ xác nhận)
    public function cancel($id)
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Chỉ có thể hủy đơn khi đang ở trạng thái Chờ xác nhận.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Đã hủy đơn đặt tour #' . $booking->booking_code);
    }

    // Xuất Vé điện tử PDF
    public function downloadTicket($id)
    {
        $booking = Booking::with(['details.tour', 'payment'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if (!in_array($booking->status, ['confirmed', 'completed'])) {
            return back()->with('error', 'Vé điện tử chỉ khả dụng sau khi đơn đặt tour được xác nhận giữ chỗ.');
        }

        $pdf = Pdf::loadView('bookings.ticket_pdf', compact('booking'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Ve-Dien-Tu-' . $booking->booking_code . '.pdf');
    }

    // Làm mới thời gian hiệu lực mã QR thanh toán (5 phút)
    public function refreshQr($id)
    {
        $booking = Booking::with('payment')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if (!in_array($booking->status, ['pending', 'confirmed']) || ($booking->payment->payment_status ?? '') === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Đơn đặt tour này không ở trạng thái chờ thanh toán.'
            ], 400);
        }

        $booking->touch();
        if ($booking->payment) {
            $booking->payment->touch();
        }

        $baseTime = ($booking->payment && $booking->payment->updated_at)
            ? $booking->payment->updated_at
            : $booking->updated_at;

        $expiresAtMs = $baseTime->copy()->addMinutes(5)->timestamp * 1000;

        return response()->json([
            'success' => true,
            'expires_at_ms' => $expiresAtMs,
        ]);
    }

    // Kiểm tra trạng thái thanh toán thời gian thực (Ajax gọi mỗi 3 giây khi mở mã QR)
    public function checkPaymentStatus($id)
    {
        $booking = Booking::with('payment')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if (($booking->payment->payment_status ?? '') === 'paid') {
            return response()->json([
                'paid' => true,
                'booking_code' => $booking->booking_code,
                'amount' => number_format($booking->total_price),
            ]);
        }

        $sepayToken = env('SEPAY_API_TOKEN');
        if (!empty($sepayToken)) {
            try {
                $response = Http::withToken($sepayToken)
                    ->timeout(5)
                    ->get('https://my.sepay.vn/userapi/transactions/list', [
                        'limit' => 15,
                    ]);

                if ($response->successful()) {
                    $transactions = $response->json('transactions', []);
                    $cleanCode = strtoupper(str_replace('-', '', $booking->booking_code));

                    foreach ($transactions as $tx) {
                        $amountIn = (float) ($tx['amount_in'] ?? 0);
                        $content = strtoupper((string) ($tx['transaction_content'] ?? ''));
                        $cleanContent = str_replace('-', '', $content);

                        if ($amountIn >= (float) $booking->total_price
                            && (str_contains($content, strtoupper($booking->booking_code)) || str_contains($cleanContent, $cleanCode))) {
                            $this->markBookingAsPaid($booking, $tx['reference_number'] ?? ($tx['id'] ?? null));

                            return response()->json([
                                'paid' => true,
                                'booking_code' => $booking->booking_code,
                                'amount' => number_format($booking->total_price),
                            ]);
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Bỏ qua lỗi mạng tạm thời để vòng lặp 3 giây tiếp theo kiểm tra lại
            }
        }

        return response()->json(['paid' => false]);
    }

    // Webhook nhận thông báo đẩy tức thì từ SePay khi có tiền vào MB Bank
    public function sepayWebhook(Request $request)
    {
        $transferType = $request->input('transferType');
        $amount = (float) $request->input('transferAmount', 0);
        $content = strtoupper((string) $request->input('content', ''));

        if ($transferType !== 'in' || $amount <= 0 || empty($content)) {
            return response()->json(['success' => false, 'message' => 'Bỏ qua giao dịch'], 200);
        }

        $unpaidBookings = Booking::with('payment')
            ->whereIn('status', ['pending', 'confirmed'])
            ->get();

        foreach ($unpaidBookings as $booking) {
            if (($booking->payment->payment_status ?? '') === 'paid') {
                continue;
            }

            $cleanCode = strtoupper(str_replace('-', '', $booking->booking_code));
            $cleanContent = str_replace('-', '', $content);

            if ($amount >= (float) $booking->total_price
                && (str_contains($content, strtoupper($booking->booking_code)) || str_contains($cleanContent, $cleanCode))) {
                $this->markBookingAsPaid($booking, $request->input('referenceCode'));
                return response()->json(['success' => true]);
            }
        }

        return response()->json(['success' => false, 'message' => 'Không tìm thấy đơn khớp mã'], 200);
    }

    // Kiểm tra và tính số tiền giảm từ mã khuyến mãi (dùng chung cho checkPromotion & store)
    private function resolvePromotion(string $code, float $subtotal, bool $lockForUpdate = false): array
    {
        $query = Promotion::whereRaw('UPPER(code) = ?', [$code]);
        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        $promo = $query->first();

        if (!$promo) {
            return [
                'valid' => false,
                'status' => 404,
                'message' => 'Mã giảm giá không tồn tại.',
            ];
        }

        if (!$promo->is_active) {
            return [
                'valid' => false,
                'status' => 422,
                'message' => 'Mã giảm giá hiện đang tạm khóa.',
            ];
        }

        $today = now()->toDateString();

        if (!empty($promo->start_date) && $today < Carbon::parse($promo->start_date)->toDateString()) {
            return [
                'valid' => false,
                'status' => 422,
                'message' => 'Mã giảm giá chưa đến thời gian áp dụng.',
            ];
        }

        if (!empty($promo->end_date) && $today > Carbon::parse($promo->end_date)->toDateString()) {
            return [
                'valid' => false,
                'status' => 422,
                'message' => 'Mã giảm giá đã hết hạn sử dụng.',
            ];
        }

        if ($promo->usage_limit !== null && $promo->used_count >=$promo->usage_limit) {
            return [
                'valid' => false,
                'status' => 422,
                'message' => 'Mã giảm giá đã hết lượt sử dụng.',
            ];
        }

        if ($subtotal < (float) ($promo->min_order_value ?? 0)) {
            return [
                'valid' => false,
                'status' => 422,
                'message' => 'Đơn tối thiểu để áp dụng mã này là ' . number_format($promo->min_order_value) . 'đ.',
            ];
        }

        if ($promo->discount_type === 'percent') {$discountAmount = $subtotal * ((float)$promo->discount_value / 100);

            if (!empty($promo->max_discount) && (float) $promo->max_discount > 0) {$discountAmount = min($discountAmount, (float)$promo->max_discount);
            }
        } else {
            $discountAmount = (float)$promo->discount_value;
        }

        $discountAmount = min(round($discountAmount),$subtotal);

        $extraNote = ($promo->discount_type === 'percent' && !empty($promo->max_discount) && (float)$promo->max_discount > 0)
            ? ' (tối đa ' . number_format($promo->max_discount) . 'đ)'
            : '';

        return [
            'valid' => true,
            'status' => 200,
            'promotion' => $promo,
            'discount_amount' => $discountAmount,
            'message' => 'Áp dụng mã ' . $promo->code . ' thành công' . $extraNote . '!',
        ];
    }

    // Cập nhật trạng thái Đã thanh toán & Đã giữ chỗ cho đơn hàng
    private function markBookingAsPaid(Booking $booking,$transactionRef = null)
    {
        DB::transaction(function () use ($booking,$transactionRef) {
            if ($booking->status === 'pending') {$booking->update(['status' => 'confirmed']);
            }

            if ($booking->payment) {
                $paymentColumns = Schema::getColumnListing('payments');$updateData = ['payment_status' => 'paid'];

                if (in_array('paid_at', $paymentColumns)) {$updateData['paid_at'] = now();
                }
                if ($transactionRef && in_array('transaction_id',$paymentColumns)) {
                    $updateData['transaction_id'] =$transactionRef;
                }

                $booking->payment->forceFill($updateData)->save();
            }
        });
    }
}