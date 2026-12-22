<?php

namespace App\Http\Controllers;

use App\Mail\RegisterOtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Tài khoản của bạn đã bị khóa.']);
            }

            $request->session()->regenerate();

            return $user->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }

        return back()->withErrors([
            'email' => 'Email hoặc mật khẩu không chính xác.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // Bước 1: Nhận form đăng ký -> Tạo mã OTP -> Gửi về Gmail -> Chuyển sang trang nhập mã
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $otp = (string) random_int(100000, 999999);

        try {
            Mail::to($data['email'])->send(new RegisterOtpMail($otp, $data['name']));
        } catch (\Throwable $e) {
            Log::error('Lỗi gửi OTP đăng ký: ' . $e->getMessage());
            return back()->withInput()->withErrors([
                'email' => 'Không thể gửi mã xác nhận tới Gmail này. Vui lòng kiểm tra cấu hình MAIL trong .env.',
            ]);
        }

        session([
            'pending_registration' => [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'] ?? null,
                'password' => Hash::make($data['password']),
                'otp' => $otp,
                'expires_at' => now()->addMinutes(5)->timestamp,
            ],
        ]);

        return redirect()->route('register.verify')
            ->with('success', 'Mã xác nhận 6 số đã được gửi tới ' . $data['email']);
    }

    // Bước 2: Hiển thị giao diện nhập mã OTP
    public function showVerifyOtp()
    {
        $pending = session('pending_registration');
        if (!$pending) {
            return redirect()->route('register')->with('error', 'Phiên đăng ký đã hết hạn, vui lòng nhập lại thông tin.');
        }

        return view('auth.verify-otp', ['email' => $pending['email']]);
    }

    // Bước 3: Kiểm tra mã OTP -> Tạo tài khoản trong MySQL & tự đăng nhập
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ], [
            'otp.required' => 'Vui lòng nhập mã xác nhận 6 số.',
            'otp.digits' => 'Mã xác nhận phải gồm đúng 6 chữ số.',
        ]);

        $pending = session('pending_registration');
        if (!$pending) {
            return redirect()->route('register')->with('error', 'Phiên đăng ký đã hết hạn, vui lòng thực hiện lại.');
        }

        if (now()->timestamp > $pending['expires_at']) {
            return back()->withErrors(['otp' => 'Mã xác nhận đã hết hạn (quá 5 phút). Vui lòng bấm gửi lại mã mới.']);
        }

        if (trim($request->otp) !== $pending['otp']) {
            return back()->withErrors(['otp' => 'Mã xác nhận không chính xác. Vui lòng kiểm tra lại Gmail.']);
        }

        // Kiểm tra lại email phòng trường hợp trùng trong lúc chờ xác thực
        if (User::where('email', $pending['email'])->exists()) {
            session()->forget('pending_registration');
            return redirect()->route('login')->with('error', 'Email này đã được đăng ký trước đó.');
        }

        $user = User::create([
            'name' => $pending['name'],
            'email' => $pending['email'],
            'phone' => $pending['phone'],
            'address' => $pending['address'],
            'password' => $pending['password'],
            'role' => 'customer',
            'is_active' => 1,
        ]);

        session()->forget('pending_registration');
        Auth::login($user);

        return redirect()->route('home')->with('success', 'Xác thực thành công! Chào mừng bạn đến với VN-Travel.');
    }

    // Gửi lại mã OTP mới nếu khách chưa nhận được thư
    public function resendOtp()
    {
        $pending = session('pending_registration');
        if (!$pending) {
            return redirect()->route('register');
        }

        $newOtp = (string) random_int(100000, 999999);

        try {
            Mail::to($pending['email'])->send(new RegisterOtpMail($newOtp, $pending['name']));
        } catch (\Throwable $e) {
            Log::error('Lỗi gửi lại OTP: ' . $e->getMessage());
            return back()->withErrors(['otp' => 'Không thể gửi lại email lúc này, vui lòng thử lại sau.']);
        }

        $pending['otp'] = $newOtp;
        $pending['expires_at'] = now()->addMinutes(5)->timestamp;
        session(['pending_registration' => $pending]);

        return back()->with('success', 'Đã gửi lại mã xác nhận mới tới ' . $pending['email']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function editProfile()
    {
        $user = Auth::user();
        return view('auth.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $user->update($data);

        return back()->with('success', 'Cập nhật thông tin cá nhân thành công!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Đổi mật khẩu thành công!');
    }
}