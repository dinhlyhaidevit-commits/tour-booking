@extends('layouts.app')

@section('title', 'Hồ sơ cá nhân')

@section('content')
<div class="row g-4 justify-content-center">
    <!-- Cột 1: Thông tin cá nhân -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-person-vcard-fill text-primary me-2"></i>Thông Tin Cá Nhân
            </div>
            <div class="card-body p-4">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Địa chỉ Email (không thể thay đổi)</label>
                        <input type="email" class="form-control bg-light" value="{{ $user->email }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Họ và tên</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Số điện thoại mặc định</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Địa chỉ liên hệ</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}" placeholder="Số nhà, đường, quận/huyện, tỉnh/thành...">
                    </div>
                    <button type="submit" class="btn btn-primary fw-semibold rounded-pill px-4">
                        <i class="bi bi-check-lg me-1"></i> Lưu thay đổi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Cột 2: Đổi mật khẩu -->
    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-shield-lock-fill text-warning me-2"></i>Đổi Mật Khẩu
            </div>
            <div class="card-body p-4">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mật khẩu hiện tại</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mật khẩu mới (tối thiểu 6 ký tự)</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Nhập lại mật khẩu mới</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-dark fw-semibold rounded-pill px-4">
                        <i class="bi bi-key-fill me-1"></i> Cập nhật mật khẩu
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection