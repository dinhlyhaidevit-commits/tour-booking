@extends('layouts.app')

@section('title', 'Xác nhận mã OTP')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card border-0 shadow rounded-4 overflow-hidden">
            <div class="bg-primary text-white text-center p-4">
                <i class="bi bi-envelope-check-fill fs-1"></i>
                <h4 class="fw-bold mt-2 mb-1">Xác Thực Email</h4>
                <p class="small mb-0 opacity-75">Mã 6 số đã được gửi tới <strong>{{ $email }}</strong></p>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('register.verify.submit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-center d-block">Nhập mã xác nhận từ Gmail</label>
                        <input type="text" name="otp" maxlength="6" inputmode="numeric" pattern="[0-9]{6}"
                               class="form-control form-control-lg text-center fw-bold fs-3 @error('otp') is-invalid @enderror"
                               style="letter-spacing: 10px;" placeholder="000000" autofocus required>
                        @error('otp')
                            <div class="invalid-feedback text-center">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold rounded-pill mb-3">
                        Xác nhận & Tạo tài khoản
                    </button>
                </form>

                <div class="text-center border-top pt-3">
                    <span class="text-muted small">Chưa nhận được mã trong hộp thư?</span>
                    <form action="{{ route('register.resend') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link btn-sm fw-semibold text-decoration-none p-0 ms-1">
                            Gửi lại mã mới
                        </button>
                    </form>
                    <div class="mt-2">
                        <a href="{{ route('register') }}" class="small text-secondary text-decoration-none">
                            &larr; Nhập lại email khác
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection