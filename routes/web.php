<?php

use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminSystemController;
use App\Http\Controllers\Admin\AdminTourController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\TourController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

// 1. Trang công khai (Ai cũng xem và đặt tour nhanh được)
Route::get('/', [TourController::class, 'index'])->name('home');
Route::get('/tours/{id}', [TourController::class, 'show'])->name('tours.show');
Route::post('/tours/{tourId}/book', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/dat-tour-thanh-cong/{booking}', [BookingController::class, 'guestShow'])
    ->name('bookings.guest.show')
    ->middleware('signed');

// 2. Nhóm Guest (Chỉ dành cho khách chưa đăng nhập)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Xác thực mã OTP qua Gmail khi tạo tài khoản
    Route::get('/register/verify', [AuthController::class, 'showVerifyOtp'])->name('register.verify');
    Route::post('/register/verify', [AuthController::class, 'verifyOtp'])->name('register.verify.submit');
    Route::post('/register/resend-otp', [AuthController::class, 'resendOtp'])->name('register.resend');
});

// 3. Nhóm Customer (Khách hàng đã đăng nhập)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Hồ sơ cá nhân & Đổi mật khẩu
    Route::get('/profile', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    // Giỏ lưu tour quan tâm
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{tourId}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{itemId}', [CartController::class, 'remove'])->name('cart.remove');

    // Kiểm tra mã giảm giá AJAX (ưu đãi chỉ dành cho thành viên đã đăng nhập)
    Route::post('/promotions/check', [BookingController::class, 'checkPromotion'])->name('promotions.check');

    // Quản lý đơn cá nhân, QR thanh toán & Xuất Vé điện tử PDF
    Route::get('/my-bookings', [BookingController::class, 'history'])->name('bookings.history');
    Route::patch('/my-bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/my-bookings/{id}/ticket', [BookingController::class, 'downloadTicket'])->name('bookings.ticket');
    Route::post('/my-bookings/{id}/refresh-qr', [BookingController::class, 'refreshQr'])->name('bookings.refresh_qr');
    Route::get('/my-bookings/{id}/check-payment', [BookingController::class, 'checkPaymentStatus'])->name('bookings.check_payment');

    // Đánh giá tour
    Route::post('/tours/{tourId}/reviews', [TourController::class, 'storeReview'])->name('reviews.store');
});

// 4. Nhóm Admin (Quản trị viên)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('tours', AdminTourController::class);

    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');

    Route::get('/categories', [AdminSystemController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [AdminSystemController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [AdminSystemController::class, 'destroyCategory'])->name('categories.destroy');

    Route::get('/promotions', [AdminSystemController::class, 'promotions'])->name('promotions.index');
    Route::post('/promotions', [AdminSystemController::class, 'storePromotion'])->name('promotions.store');
    Route::patch('/promotions/{promotion}/toggle', [AdminSystemController::class, 'togglePromotion'])->name('promotions.toggle');

    Route::get('/customers', [AdminSystemController::class, 'customers'])->name('customers.index');
    Route::patch('/customers/{user}/toggle', [AdminSystemController::class, 'toggleCustomer'])->name('customers.toggle');

    Route::get('/reviews', [AdminSystemController::class, 'reviews'])->name('reviews.index');
    Route::patch('/reviews/{review}/toggle', [AdminSystemController::class, 'toggleReview'])->name('reviews.toggle');
    Route::delete('/reviews/{review}', [AdminSystemController::class, 'destroyReview'])->name('reviews.destroy');
});

// 5. Webhook nhận thông báo giao dịch tự động từ SePay
Route::post('/webhook/sepay', [BookingController::class, 'sepayWebhook'])
    ->withoutMiddleware([ValidateCsrfToken::class, VerifyCsrfToken::class])
    ->name('webhook.sepay');