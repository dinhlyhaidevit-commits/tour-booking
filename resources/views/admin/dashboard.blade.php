@extends('layouts.admin')

@section('title', 'Dashboard Quản Trị')
@section('page_title', 'Tổng quan Hệ thống & Doanh thu')

@section('content')
<!-- 4 Thẻ KPI -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="opacity-75">Doanh thu hoàn thành</small>
                    <h4 class="fw-bold mb-0 mt-1">{{ number_format($stats->total_revenue ?? 0) }}đ</h4>
                </div>
                <i class="bi bi-cash-coin fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 bg-warning text-dark p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="opacity-75">Đơn chờ xác nhận</small>
                    <h4 class="fw-bold mb-0 mt-1">{{ $stats->pending_bookings ?? 0 }} / {{ $stats->total_bookings ?? 0 }}</h4>
                </div>
                <i class="bi bi-hourglass-split fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 bg-success text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="opacity-75">Tour đang mở bán</small>
                    <h4 class="fw-bold mb-0 mt-1">{{ $stats->active_tours ?? 0 }} Tour</h4>
                </div>
                <i class="bi bi-airplane fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 bg-info text-dark p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="opacity-75">Tổng khách hàng</small>
                    <h4 class="fw-bold mb-0 mt-1">{{ $stats->total_customers ?? 0 }}</h4>
                </div>
                <i class="bi bi-people-fill fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<!-- Báo cáo doanh thu theo tháng & Đơn đặt mới nhất -->
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span>Doanh thu năm {{ $year }}</span>
                <form method="GET" class="d-flex gap-1">
                    <input type="number" name="year" value="{{ $year }}" class="form-control form-control-sm" style="width: 85px;">
                    <button class="btn btn-sm btn-outline-primary">Xem</button>
                </form>
            </div>
            <div class="card-body">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tháng</th>
                            <th>Tổng đơn</th>
                            <th>Hoàn thành</th>
                            <th class="text-end">Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($monthlyRevenue as $row)
                            <tr>
                                <td>Tháng {{ $row->month }}</td>
                                <td>{{ $row->total_orders }}</td>
                                <td><span class="badge bg-success">{{ $row->completed_orders }}</span></td>
                                <td class="text-end fw-bold text-danger">{{ number_format($row->revenue) }}đ</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Chưa có dữ liệu doanh thu năm {{ $year }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white fw-bold py-3">Đơn đặt Tour mới nhất</div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Tour</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBookings as $b)
                            <tr>
                                <td><a href="{{ route('admin.bookings.show', $b->booking_id) }}" class="fw-bold text-decoration-none">{{ $b->booking_code }}</a></td>
                                <td>{{ $b->customer_name }}<br><small class="text-muted">{{ $b->customer_phone }}</small></td>
                                <td><small>{{ \Illuminate\Support\Str::limit($b->tour_title, 30) }}</small></td>
                                <td class="fw-bold text-danger">{{ number_format($b->total_price) }}đ</td>
                                <td><span class="badge bg-secondary">{{ $b->booking_status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">Chưa có đơn đặt tour nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection