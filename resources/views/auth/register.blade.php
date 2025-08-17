@extends('layouts.app')
@section('title', 'Đăng ký')

@section('content')
<div class="max-w-md mx-auto mt-10 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold text-center mb-6">📝 Đăng ký</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        {{-- Họ tên --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Họ tên</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-green-300">
            @error('name')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-green-300">
            @error('email')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Mật khẩu --}}
        <div class="mb-4 relative">
            <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu</label>
            <input type="password" name="password" id="password" required
                class="w-full border border-gray-300 rounded px-3 py-2 pr-10 focus:outline-none focus:ring focus:ring-green-300">
            <button type="button" onclick="togglePassword('password')" 
                class="absolute right-3 top-9 text-gray-500 hover:text-green-600">
                👁️
            </button>
            @error('password')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Nhập lại mật khẩu --}}
        <div class="mb-4 relative">
            <label class="block text-sm font-medium text-gray-700 mb-1">Nhập lại mật khẩu</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                class="w-full border border-gray-300 rounded px-3 py-2 pr-10 focus:outline-none focus:ring focus:ring-green-300">
            <button type="button" onclick="togglePassword('password_confirmation')" 
                class="absolute right-3 top-9 text-gray-500 hover:text-green-600">
                👁️
            </button>
        </div>

        {{-- Nút đăng ký --}}
        <div class="text-center mt-6">
            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded">
                Đăng ký
            </button>
        </div>
    </form>

    {{-- Link đăng nhập --}}
    <p class="mt-4 text-center text-sm text-gray-600">
        Đã có tài khoản?
        <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-medium">Đăng nhập</a>
    </p>
</div>

{{-- JS toggle mật khẩu --}}
<script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endsection
