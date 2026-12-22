@extends('layouts.app')

@section('title', 'Đăng ký tài khoản')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-6">
        <div class="card border-0 shadow rounded-4 overflow-hidden">
            <div class="bg-primary text-white text-center py-4">
                <i class="bi bi-person-plus-fill fs-1"></i>
                <h4 class="fw-bold mb-0 mt-2">Đăng Ký Tài Khoản</h4>
                <small class="opacity-75">Tạo tài khoản để đặt tour và nhận mã giảm giá</small>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Họ và tên</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Số điện thoại</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Địa chỉ</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address') }}">
                    </div>
                    <div class="row g-2 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mật khẩu (tối thiểu 6 ký tự)</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password" title="Hiện/Ẩn mật khẩu">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Xác nhận mật khẩu</label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password_confirmation" title="Hiện/Ẩn mật khẩu">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold rounded-pill">Tạo tài khoản</button>
                </form>
                <div class="text-center mt-3 small">
                    Đã có tài khoản? <a href="{{ route('login') }}" class="fw-bold text-decoration-none">Đăng nhập ngay</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputs = [
        document.getElementById('password'),
        document.getElementById('password_confirmation')
    ].filter(Boolean);
    const buttons = document.querySelectorAll('.toggle-password');

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            const shouldShow = inputs.some(input => input.type === 'password');

            inputs.forEach(function (input) {
                input.type = shouldShow ? 'text' : 'password';
            });

            buttons.forEach(function (btn) {
                const icon = btn.querySelector('i');
                if (!icon) return;
                icon.classList.toggle('bi-eye', !shouldShow);
                icon.classList.toggle('bi-eye-slash', shouldShow);
            });
        });
    });
});
</script>
@endsection