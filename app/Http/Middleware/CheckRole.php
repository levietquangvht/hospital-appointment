<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Xử lý request và kiểm tra quyền truy cập.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Nếu chưa đăng nhập
        if (!Auth::check()) {
            // Nếu muốn API trả JSON thì dùng: return response()->json(['error' => 'Unauthorized'], 401);
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Nếu user role là string
        if (!in_array($user->role, $roles)) {
            abort(403, 'Bạn không có quyền truy cập.');
        }

        return $next($request);
    }
}
