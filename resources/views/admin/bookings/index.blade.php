@extends('layouts.admin')

@section('title', 'Quản lý Đơn đặt Tour')
@section('page_title', 'Danh sách Đơn đặt Tour')

@section('content')
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="booking_code" class="form-control" placeholder="Tìm theo mã đơn (BK-...)" value="{{ request('booking_code') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Đã giữ chỗ</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Lọc đơn</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Mã Đơn</th>
                    <th>Khách hàng</th>
                    <th>Tour đặt</th>
                    <th>Tổng tiền</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái đơn</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td class="fw-bold text-primary">{{ $booking->booking_code }}</td>
                        <td>
                            <strong>{{ $booking->customer_name }}</strong><br>
                            <small class="text-muted">{{ $booking->customer_phone }}</small>
                        </td>
                        <td>
                            @foreach($booking->details as $d)
                                <div>{{ $d->tour->title ?? 'Tour' }}</div>
                                <small class="text-muted">{{ $d->adults_count }} NL, {{ $d->children_count }} TE</small>
                            @endforeach
                        </td>
                        <td class="fw-bold text-danger">{{ number_format($booking->total_price) }}đ</td>
                        <td>
                            <span class="badge bg-{{ ($booking->payment->payment_status ?? '') == 'paid' ? 'success' : 'warning text-dark' }}">
                                {{ strtoupper($booking->payment->method ?? '') }} - {{ $booking->payment->payment_status ?? 'unpaid' }}
                            </span>
                        </td>
                        <td><span class="badge bg-info text-dark">{{ $booking->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-sm btn-primary rounded-pill px-3">Xử lý đơn</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Chưa có đơn đặt tour nào.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">{{ $bookings->withQueryString()->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection