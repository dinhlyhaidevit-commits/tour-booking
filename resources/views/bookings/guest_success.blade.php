@extends('layouts.app')

@section('title', 'Đặt tour thành công - #' . $booking->booking_code)

@section('content')
@php
    $detail = $booking->details->first();
    $tour = $detail?->tour;
    $methodLabel = match ($booking->payment->method ?? '') {
        'bank_transfer' => 'Chuyển khoản ngân hàng (VietQR)',
        'vnpay' => 'Ví điện tử VNPay',
        'momo' => 'Ví điện tử MoMo',
        'cod' => 'Thanh toán tại văn phòng',
        default => 'Đang cập nhật',
    };
@endphp

<div class="row justify-content-center py-3">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="bg-success text-white text-center py-4 px-3">
                <i class="bi bi-check-circle-fill fs-1"></i>
                <h4 class="fw-bold mb-1 mt-2">Đặt Tour Thành Công!</h4>
                <p class="mb-0 opacity-75">Mã đơn hàng của bạn: <strong class="text-warning">{{ $booking->booking_code }}</strong></p>
            </div>

            <div class="card-body p-4">
                <div class="alert alert-warning rounded-3 small mb-4">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    Bạn đang đặt với tư cách khách không đăng nhập. Hãy <strong>lưu lại mã đơn #{{ $booking->booking_code }}</strong> hoặc chụp màn hình này để đối chiếu khi thanh toán và nhận vé.
                </div>

                <h6 class="fw-bold mb-3">Thông tin đơn đặt tour</h6>
                <div class="bg-light rounded-3 border p-3 mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tour đã đặt:</span>
                        <strong class="text-end">{{ $tour->title ?? 'Tour du lịch' }}</strong>
                    </div>
                    @if($detail && $detail->departure_date)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Ngày khởi hành:</span>
                            <strong>{{ \Carbon\Carbon::parse($detail->departure_date)->format('d/m/Y') }}</strong>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Số lượng khách:</span>
                        <strong>{{ $detail->adults_count ?? 1 }} người lớn{{ ($detail->children_count ?? 0) > 0 ? ', ' . $detail->children_count . ' trẻ em' : '' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Người đặt:</span>
                        <strong>{{ $booking->customer_name }} ({{ $booking->customer_phone }})</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Email nhận vé:</span>
                        <strong>{{ $booking->customer_email }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Thanh toán:</span>
                        <strong>{{ $methodLabel }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
                        <span class="fw-bold">Tổng cần thanh toán:</span>
                        <span class="fs-5 fw-bold text-danger">{{ number_format($booking->total_price) }} VNĐ</span>
                    </div>
                </div>

                <div class="bg-primary-subtle border border-primary-subtle rounded-3 p-3 mb-4">
                    <div class="fw-bold text-primary mb-1">
                        <i class="bi bi-gift-fill me-1"></i> Muốn nhận mã giảm giá cho lần đặt sau?
                    </div>
                    <p class="small text-dark mb-2">
                        Tạo tài khoản chỉ mất 30 giây để áp dụng Voucher khuyến mãi, theo dõi trạng thái thanh toán và tải vé điện tử PDF mọi lúc.
                    </p>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">Đăng ký ngay</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold ms-1">Đăng nhập</a>
                </div>

                <div class="text-center">
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i> Quay lại khám phá Tour
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection