@extends('layouts.admin')

@section('title', 'Quản lý Tour')
@section('page_title', 'Danh sách Tour Du Lịch')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <form method="GET" action="{{ route('admin.tours.index') }}" class="d-flex gap-2">
        <input type="text" name="keyword" class="form-control" placeholder="Tìm mã hoặc tên tour..." value="{{ request('keyword') }}">
        <button type="submit" class="btn btn-outline-primary">Tìm</button>
    </form>
    <a href="{{ route('admin.tours.create') }}" class="btn btn-primary fw-semibold">
        <i class="bi bi-plus-lg me-1"></i> Thêm Tour Mới
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Mã Tour</th>
                    <th>Tên Tour</th>
                    <th>Điểm đến</th>
                    <th>Giá NL / TE</th>
                    <th>Chỗ trống</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tours as $tour)
                    <tr>
                        <td class="fw-bold text-primary">{{ $tour->tour_code }}</td>
                        <td>
                            <strong>{{ $tour->title }}</strong><br>
                            <small class="text-muted">{{ $tour->category->name ?? '' }} • {{ $tour->duration }}</small>
                        </td>
                        <td>
                            {{ $tour->destination }}<br>
                            <small class="text-muted">Đi: {{ \Carbon\Carbon::parse($tour->departure_date)->format('d/m/Y') }}</small>
                        </td>
                        <td>
                            <span class="text-danger fw-bold">{{ number_format($tour->price_adult) }}đ</span><br>
                            <small class="text-muted">TE: {{ number_format($tour->price_child) }}đ</small>
                        </td>
                        <td><span class="badge bg-info text-dark">{{ $tour->available_slots }} chỗ</span></td>
                        <td>
                            @if($tour->is_active)
                                <span class="badge bg-success">Mở bán</span>
                            @else
                                <span class="badge bg-secondary">Tạm ẩn</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.tours.edit', $tour->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                            <form action="{{ route('admin.tours.destroy', $tour->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn chắc chắn muốn xóa tour này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Chưa có tour nào trong hệ thống.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $tours->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection