@extends('layouts.admin')

@section('title', 'Quản lý Đánh giá')
@section('page_title', 'Đánh giá & Bình luận từ Khách hàng')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Khách hàng</th>
                    <th>Tour</th>
                    <th>Số sao</th>
                    <th>Nội dung</th>
                    <th>Hiển thị</th>
                    <th class="text-end">Xóa</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $r)
                    <tr>
                        <td class="fw-bold">{{ $r->user->name ?? 'Khách' }}</td>
                        <td><small>{{ $r->tour->title ?? '' }}</small></td>
                        <td class="text-warning fw-bold">{{ $r->rating }} ★</td>
                        <td>{{ $r->comment }}</td>
                        <td>
                            <form action="{{ route('admin.reviews.toggle', $r->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-{{ $r->is_approved ? 'success' : 'secondary' }} rounded-pill px-3">
                                    {{ $r->is_approved ? 'Đang hiện' : 'Đang ẩn' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end">
                            <form action="{{ route('admin.reviews.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Xóa đánh giá này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Chưa có đánh giá nào.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">{{ $reviews->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection