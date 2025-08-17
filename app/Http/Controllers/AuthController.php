<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Áp middleware để bảo vệ các route phù hợp
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Hiển thị form đăng nhập
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Xử lý đăng nhập
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = [
            'email'    => strtolower($request->email),
            'password' => $request->password,
        ];

        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Chuyển hướng theo vai trò user
            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard')->with('success', 'Đăng nhập thành công (Admin)!'),
                'user'  => redirect()->route('appointments.index')->with('success', 'Đăng nhập thành công!'),
                default => $this->handleInvalidRole($request),
            };
        }

        // Đăng nhập thất bại
        return back()->withErrors([
            'email' => 'Email hoặc mật khẩu không đúng.',
        ])->withInput($request->only('email'));
    }

    /**
     * Hiển thị form đăng ký
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Xử lý đăng ký
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => strtolower($request->email),
            'password' => Hash::make($request->password),
            'role'     => 'user', // Mặc định role user
        ]);

        // Tự động đăng nhập sau khi đăng ký thành công
        Auth::login($user);

        return redirect()->route('appointments.index')->with('success', 'Đăng ký và đăng nhập thành công!');
    }

    /**
     * Xử lý đăng xuất
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Đăng xuất thành công!');
    }

    /**
     * Xử lý khi role không hợp lệ
     */
    protected function handleInvalidRole(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();

        abort(403, 'Vai trò không hợp lệ.');
    }
}
