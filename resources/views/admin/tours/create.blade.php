@extends('layouts.admin')

@section('title', 'Thêm Tour Mới')
@section('page_title', 'Thêm Tour Du Lịch Mới')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.tours.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách Tour
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.tours.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Mã Tour <span class="text-danger">*</span></label>
                    <input type="text" name="tour_code" class="form-control" placeholder="VD: DN-BA-01" value="{{ old('tour_code') }}" required>
                </div>

                <div class="col-md-8">
                    <label class="form-label fw-semibold">Tên Tour <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" placeholder="VD: Đà Nẵng - Bà Nà Hills - Hội An 3N2Đ" value="{{ old('title') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Danh mục <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select" required>
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Điểm đến <span class="text-danger">*</span></label>
                    <input type="text" name="destination" class="form-control" placeholder="VD: Đà Nẵng" value="{{ old('destination') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nơi khởi hành <span class="text-danger">*</span></label>
                    <input type="text" name="departure_location" class="form-control" value="{{ old('departure_location', 'TP. Hồ Chí Minh') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Thời lượng <span class="text-danger">*</span></label>
                    <input type="text" name="duration" class="form-control" placeholder="VD: 3 Ngày 2 Đêm" value="{{ old('duration') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Ngày khởi hành <span class="text-danger">*</span></label>
                    <input type="date" name="departure_date" class="form-control" value="{{ old('departure_date') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Số chỗ nhận khách <span class="text-danger">*</span></label>
                    <input type="number" name="available_slots" class="form-control" min="1" value="{{ old('available_slots', 20) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Giá người lớn (VNĐ) <span class="text-danger">*</span></label>
                    <input type="number" name="price_adult" class="form-control" min="0" placeholder="VD: 3500000" value="{{ old('price_adult') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Giá trẻ em (VNĐ) <span class="text-danger">*</span></label>
                    <input type="number" name="price_child" class="form-control" min="0" placeholder="VD: 1750000" value="{{ old('price_child', 0) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Hình ảnh đại diện</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Mô tả ngắn <span class="text-danger">*</span></label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Giới thiệu điểm nổi bật của chuyến đi..." required>{{ old('description') }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Lịch trình chi tiết</label>
                    <textarea name="itinerary" class="form-control" rows="6" placeholder="Ngày 1: ...&#10;Ngày 2: ...">{{ old('itinerary') }}</textarea>
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="isActive">Mở bán tour ngay sau khi tạo</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4 fw-bold rounded-pill">
                    <i class="bi bi-plus-circle me-1"></i> Lưu Tour Mới
                </button>
                <a href="{{ route('admin.tours.index') }}" class="btn btn-light border px-4 rounded-pill">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection