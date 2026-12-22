@extends('layouts.app')

@section('title', 'Đăng nhập hệ thống')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card border-0 shadow rounded-4 overflow-hidden">
            <div class="bg-primary text-white text-center py-4">
                <i class="bi bi-person-circle fs-1"></i>
                <h4 class="fw-bold mb-0 mt-2">Đăng Nhập</h4>
                <small class="opacity-75">Chào mừng bạn quay lại với VN-Travel</small>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Địa chỉ Email</label>
                        <input type="email" name="email" class="form-control form-control-lg" placeholder="name@example.com" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Mật khẩu</label>
                        <input type="password" name="password" class="form-control form-control-lg" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold rounded-pill">Đăng nhập</button>
                </form>

               
            </div>
        </div>
    </div>
</div>
@endsection