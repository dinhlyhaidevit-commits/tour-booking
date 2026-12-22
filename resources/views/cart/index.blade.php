@extends('layouts.app')

@section('title', 'Tour đã lưu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-heart-fill text-danger me-2"></i>Danh Sách Tour Đã Lưu</h4>
    <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">+ Khám phá thêm</a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        @if($cart->items->isEmpty())
            <div class="text-center py-4">
                <i class="bi bi-bookmark-heart fs-1 text-muted"></i>
                <h5 class="mt-2">Chưa có tour nào được lưu</h5>
                <p class="text-muted">Lưu lại những hành trình yêu thích để dễ dàng so sánh và đặt chỗ sau.</p>
                <a href="{{ route('home') }}" class="btn btn-primary rounded-pill px-4">Xem danh sách Tour</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Thông tin Tour</th>
                            <th>Ngày khởi hành</th>
                            <th>Giá người lớn</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cart->items as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('tours.show', $item->tour_id) }}" class="fw-bold text-dark text-decoration-none">
                                        {{ $item->tour->title }}
                                    </a>
                                    <div class="small text-muted">
                                        <i class="bi bi-geo-alt text-danger"></i> {{ $item->tour->destination }} • {{ $item->tour->duration }}
                                    </div>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($item->selected_date ?? $item->tour->departure_date)->format('d/m/Y') }}</td>
                                <td class="text-danger fw-bold">{{ number_format($item->tour->price_adult) }}đ</td>
                                <td class="text-end">
                                    <a href="{{ route('tours.show', $item->tour_id) }}" class="btn btn-primary btn-sm rounded-pill px-3">Đặt ngay</a>
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection