@extends('layouts.admin')

@section('title', 'Chi tiết Đơn đặt Tour')
@section('page_title', 'Xử lý Đơn đặt Tour: ' . $booking->booking_code)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">&larr; Quay lại danh sách</a>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white fw-bold py-3">Thông tin Khách hàng & Lịch trình</div>
            <div class="card-body p-4">
                <p class="mb-1"><strong>Người đặt:</strong> {{ $booking->customer_name }} ({{ $booking->customer_phone }})</p>
                <p class="mb-1"><strong>Email:</strong> {{ $booking->customer_email }}</p>
                <p class="mb-0"><strong>Ghi chú:</strong> {{ $booking->note ?: 'Không có' }}</p>
                <hr>
                @foreach($booking->details as $detail)
                    <h6 class="fw-bold text-primary">{{ $detail->tour->title ?? 'Tour' }}</h6>
                    <p class="mb-1">Ngày khởi hành: <strong>{{ \Carbon\Carbon::parse($detail->departure_date)->format('d/m/Y') }}</strong></p>
                    <p class="mb-1">Người lớn: {{ $detail->adults_count }} x {{ number_format($detail->unit_price_adult) }}đ</p>
                    <p class="mb-1">Trẻ em: {{ $detail->children_count }} x {{ number_format($detail->unit_price_child) }}đ</p>
                @endforeach
                <hr>
                <p class="mb-1">Tạm tính: {{ number_format($booking->subtotal_price) }}đ</p>
                <p class="mb-1 text-success">Giảm giá ({{ $booking->promotion->code ?? 'Không' }}): -{{ number_format($booking->discount_amount) }}đ</p>
                <h5 class="text-danger fw-bold mt-2 mb-0">Tổng cộng: {{ number_format($booking->total_price) }}đ</h5>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white fw-bold py-3">Cập nhật Trạng thái Đơn & Thanh toán</div>
            <div class="card-body p-4">
                <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trạng thái đơn đặt</label>
                        <select name="status" class="form-select">
                            <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Chờ xác nhận (pending)</option>
                            <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Đã giữ chỗ (confirmed)</option>
                            <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Hoàn thành chuyến đi (completed)</option>
                            <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Hủy đơn & Hoàn chỗ (cancelled)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trạng thái thanh toán</label>
                        <select name="payment_status" class="form-select">
                            <option value="unpaid" {{ ($booking->payment->payment_status ?? '') == 'unpaid' ? 'selected' : '' }}>Chưa thanh toán (unpaid)</option>
                            <option value="paid" {{ ($booking->payment->payment_status ?? '') == 'paid' ? 'selected' : '' }}>Đã thanh toán (paid)</option>
                            <option value="refunded" {{ ($booking->payment->payment_status ?? '') == 'refunded' ? 'selected' : '' }}>Đã hoàn tiền (refunded)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mã giao dịch ngân hàng / VNPay</label>
                        <input type="text" name="transaction_code" class="form-control" value="{{ $booking->payment->transaction_code ?? '' }}">
                    </div>

                    <button type="submit" class="btn btn-success w-100 fw-bold rounded-pill">Lưu cập nhật</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection