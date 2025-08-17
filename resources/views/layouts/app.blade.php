<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>@yield('title') - Bệnh viện Quận 12</title>

    {{-- Tailwind CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />

    {{-- Styles bổ sung --}}
    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="text-xl font-bold text-blue-700 flex items-center space-x-1" aria-label="Bệnh viện Quận 12">
                <span>🏥</span>
                <span>Bệnh viện Quận 12</span>
            </a>

            <!-- Menu -->
            <nav class="space-x-4 text-sm sm:text-base" aria-label="Chức năng chính">
                <a href="{{ route('appointments.create') }}" class="text-gray-700 hover:text-blue-600 font-medium">Đặt lịch</a>

                @auth
                    {{-- Phân quyền: admin sẽ vào route admin, user vào route thường --}}
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.appointments.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Lịch đã đặt</a>
                        <a href="{{ route('admin.dashboard') }}" class="text-purple-600 hover:text-purple-800 font-semibold">Quản trị</a>
                    @else
                        <a href="{{ route('appointments.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Lịch đã đặt</a>
                    @endif

                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600 font-medium">Liên hệ</a>

                    <span class="text-gray-600 font-semibold">👋 {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold ml-2">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('appointments.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Lịch đã đặt</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600 font-medium">Liên hệ</a>
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-semibold">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="text-green-600 hover:underline font-semibold">Đăng ký</a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Flash Message -->
    @if(session('success'))
        <div id="flash-message" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative max-w-4xl mx-auto mt-4 shadow" role="alert" aria-live="polite">
            ✅ {{ session('success') }}
        </div>
        <script>
            setTimeout(() => {
                const flash = document.getElementById('flash-message');
                if (flash) {
                    flash.style.transition = "opacity 0.5s ease";
                    flash.style.opacity = 0;
                    setTimeout(() => flash.remove(), 500);
                }
            }, 4000);
        </script>
    @endif

    <!-- Nội dung chính -->
    <main class="flex-grow py-8 px-4 max-w-7xl mx-auto w-full" role="main">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="text-center text-sm text-gray-500 py-6 border-t bg-white" role="contentinfo">
        © {{ date('Y') }} Bệnh viện Booking. Đặt lịch khám bệnh online nhanh chóng và tiện lợi.
    </footer>

    {{-- Scripts bổ sung --}}
    @stack('scripts')
</body>
</html>
