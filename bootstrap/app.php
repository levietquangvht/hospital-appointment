<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        /**
         * Middleware toàn cục (áp dụng cho mọi request).
         * Bạn có thể thêm nếu muốn.
         * Ví dụ: $middleware->append(\App\Http\Middleware\VerifyCsrfToken::class);
         */

        // Đăng ký alias middleware để dùng trong route/middleware(['auth', 'role:admin'])
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class,
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Có thể cấu hình xử lý exception tuỳ chỉnh tại đây nếu cần
    })
    ->create();
