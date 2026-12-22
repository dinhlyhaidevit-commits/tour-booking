@extends('layouts.admin')

@section('title', 'Quản lý Khách hàng')
@section('page_title', 'Danh sách Tài khoản Khách hàng')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Số đơn đã đặt</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $c)
                    <tr>
                        <td class="fw-bold">{{ $c->name }}</td>
                        <td>{{ $c->email }}</td>
                        <td>{{ $c->phone ?? 'Chưa cập nhật' }}</td>
                        <td><span class="badge bg-info text-dark">{{ $c->bookings_count }} đơn</span></td>
                        <td>
                            <span class="badge bg-{{ $c->is_active ? 'success' : 'danger' }}">
                                {{ $c->is_active ? 'Hoạt động' : 'Bị khóa' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <form action="{{ route('admin.customers.toggle', $c->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-{{ $c->is_active ? 'danger' : 'success' }} rounded-pill px-3">
                                    {{ $c->is_active ? 'Khóa tài khoản' : 'Mở khóa' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Chưa có tài khoản khách hàng nào.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">{{ $customers->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection