@extends('layouts.app')
@section('title', 'Đăng nhập')

@section('content')
<div class="max-w-md mx-auto mt-10 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold text-center mb-6">🔐 Đăng nhập</h2>

    {{-- Thông báo thành công --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    {{-- Thông báo lỗi --}}
    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300">
            @error('email')
                <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Mật khẩu với nút 👁 --}}
        <div class="mb-4 relative">
            <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu</label>
            <input type="password" name="password" id="password"
                   class="w-full border border-gray-300 rounded px-3 py-2 pr-10 focus:outline-none focus:ring focus:ring-blue-300" required>

            <button type="button" onclick="togglePassword()" class="absolute right-3 top-9 text-gray-500 hover:text-blue-600">
                👁️
            </button>
        </div>

        {{-- Submit --}}
        <div class="text-center mt-6">
            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                Đăng nhập
            </button>
        </div>
    </form>

    {{-- Link đăng ký --}}
    <p class="mt-4 text-center text-sm text-gray-600">
        Chưa có tài khoản?
        <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-medium">Đăng ký</a>
    </p>
</div>

{{-- JS hiển thị/ẩn mật khẩu --}}
<script>
    function togglePassword() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endsection
