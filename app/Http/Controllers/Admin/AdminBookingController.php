<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['details.tour', 'payment', 'user']);

        if ($request->filled('booking_code')) {
            $query->where('booking_code', 'like', '%' . $request->booking_code . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->paginate(10);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = Booking::with(['details.tour', 'payment', 'promotion', 'user'])->findOrFail($id);
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::with('payment')->findOrFail($id);

        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'payment_status' => 'required|in:unpaid,paid,refunded',
            'transaction_code' => 'nullable|string|max:100',
        ]);

        // Cập nhật trạng thái đơn (Trigger MySQL sẽ tự hoàn chỗ nếu chuyển sang cancelled)
        $booking->update([
            'status' => $data['status'],
        ]);

        if ($booking->payment) {
            $booking->payment->update([
                'payment_status' => $data['payment_status'],
                'transaction_code' => $data['transaction_code'] ?? $booking->payment->transaction_code,
                'paid_at' => ($data['payment_status'] === 'paid' && !$booking->payment->paid_at)
                    ? now()
                    : $booking->payment->paid_at,
            ]);
        }

        return back()->with('success', 'Đã cập nhật trạng thái đơn đặt tour và thanh toán!');
    }
}