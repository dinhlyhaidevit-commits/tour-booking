@extends('layouts.app')

@section('title', 'Đặt Tour - ' . $tour->title)

@section('content')
@php
    $adultPrice = (float) $tour->price;
    $childPrice = (float) ($tour->child_price ?? ($adultPrice * 0.5));
@endphp

<div class="container py-4">
    <div class="row g-4">
        <!-- Cột trái: Form thông tin đặt chỗ -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-primary text-white py-3 rounded-top-4">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-calendar2-check me-2"></i>Thông Tin Đặt Tour Du Lịch</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('bookings.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="tour_id" value="{{ $tour->id }}">

                        <h6 class="fw-bold text-primary mb-3">1. Thông tin hành khách liên hệ</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror"
                                       value="{{ old('customer_name', Auth::user()->name) }}" required>
                                @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" name="customer_phone" class="form-control @error('customer_phone') is-invalid @enderror"
                                       value="{{ old('customer_phone', Auth::user()->phone ?? '') }}" placeholder="09xxxxxxxx" required>
                                @error('customer_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Email nhận vé điện tử <span class="text-danger">*</span></label>
                                <input type="email" name="customer_email" class="form-control @error('customer_email') is-invalid @enderror"
                                       value="{{ old('customer_email', Auth::user()->email) }}" required>
                                @error('customer_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <h6 class="fw-bold text-primary mb-3">2. Lịch khởi hành & Số lượng khách</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Ngày khởi hành <span class="text-danger">*</span></label>
                                <input type="date" name="departure_date" min="{{ date('Y-m-d') }}"
                                       class="form-control @error('departure_date') is-invalid @enderror"
                                       value="{{ old('departure_date', date('Y-m-d', strtotime('+3 days'))) }}" required>
                                @error('departure_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Người lớn (≥ 12 tuổi)</label>
                                <input type="number" id="adultsInput" name="adults_count" min="1" max="50"
                                       class="form-control" value="{{ old('adults_count', 1) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Trẻ em (5 – 11 tuổi)</label>
                                <input type="number" id="childrenInput" name="children_count" min="0" max="50"
                                       class="form-control" value="{{ old('children_count', 0) }}">
                            </div>
                        </div>

                        <h6 class="fw-bold text-primary mb-3">3. Phương thức thanh toán</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="border rounded-3 p-3 d-flex align-items-center gap-2 cursor-pointer w-100">
                                    <input type="radio" name="payment_method" value="BANK_TRANSFER" class="form-check-input mt-0" checked>
                                    <div>
                                        <div class="fw-bold">Chuyển khoản VietQR (MB Bank)</div>
                                        <small class="text-muted">Quét mã QR tự động điền số tiền</small>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="border rounded-3 p-3 d-flex align-items-center gap-2 cursor-pointer w-100">
                                    <input type="radio" name="payment_method" value="COD" class="form-check-input mt-0">
                                    <div>
                                        <div class="fw-bold">Thanh toán tại văn phòng / HDV</div>
                                        <small class="text-muted">Giữ chỗ trước, thanh toán trực tiếp</small>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Ghi chú thêm (nếu có)</label>
                            <textarea name="note" rows="2" class="form-control" placeholder="Yêu cầu ăn chay, đón tại khách sạn...">{{ old('note') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold rounded-pill">
                            Xác Nhận Đặt Tour Ngay
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Cột phải: Tóm tắt đơn hàng -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 90px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Tóm Tắt Chuyến Đi</h5>
                    <h6 class="text-primary fw-bold">{{ $tour->title }}</h6>
                    <hr>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Giá vé người lớn:</span>
                        <strong>{{ number_format($adultPrice) }} VNĐ</strong>
                    </div>
                    <div class="d-flex justify-content-between small mb-3">
                        <span class="text-muted">Giá vé trẻ em:</span>
                        <strong>{{ number_format($childPrice) }} VNĐ</strong>
                    </div>
                    <div class="bg-light p-3 rounded-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Tổng thanh toán:</span>
                        <span id="totalPriceDisplay" class="fs-5 fw-bold text-danger">
                            {{ number_format($adultPrice) }} VNĐ
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const adultPrice = {{ $adultPrice }};
    const childPrice = {{ $childPrice }};
    const adultsInput = document.getElementById('adultsInput');
    const childrenInput = document.getElementById('childrenInput');
    const totalDisplay = document.getElementById('totalPriceDisplay');

    function updateTotal() {
        const adults = Math.max(1, parseInt(adultsInput.value) || 1);
        const children = Math.max(0, parseInt(childrenInput.value) || 0);
        const total = (adults * adultPrice) + (children * childPrice);
        totalDisplay.textContent = total.toLocaleString('vi-VN') + ' VNĐ';
    }

    adultsInput.addEventListener('input', updateTotal);
    childrenInput.addEventListener('input', updateTotal);
</script>
@endsection