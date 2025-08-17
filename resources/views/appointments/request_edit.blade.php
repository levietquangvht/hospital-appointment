@extends('layouts.app')
@section('title', 'Yêu cầu sửa lịch khám')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white rounded shadow">
    <h2 class="text-2xl font-semibold mb-6">✏️ Yêu cầu sửa lịch khám #{{ $appointment->id }}</h2>

    <form action="{{ route('appointments.submitEditRequest', $appointment->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn gửi yêu cầu sửa lịch hẹn không?')">
        @csrf

        <div class="mb-4">
            <label for="name" class="block font-medium mb-1">Họ tên</label>
            <input type="text" id="name" name="name" value="{{ old('name', $appointment->name) }}" required placeholder="Nhập họ tên của bạn" class="w-full border rounded px-3 py-2">
            @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label for="phone" class="block font-medium mb-1">Số điện thoại</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $appointment->phone) }}" required placeholder="Nhập số điện thoại" class="w-full border rounded px-3 py-2">
            @error('phone') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label for="appointment_date" class="block font-medium mb-1">Ngày hẹn</label>
            <input type="date" id="appointment_date" name="appointment_date"
                value="{{ old('appointment_date', $appointment->appointment_date ? $appointment->appointment_date->format('Y-m-d') : '') }}"
                required class="w-full border rounded px-3 py-2">
            @error('appointment_date') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label for="department" class="block font-medium mb-1">Chuyên khoa</label>
            <select id="department" name="department" class="w-full border rounded px-3 py-2" required>
                @foreach ($departments as $dept)
                    <option value="{{ $dept }}" {{ old('department', $appointment->department) === $dept ? 'selected' : '' }}>
                        {{ $dept }}
                    </option>
                @endforeach
            </select>
            @error('department') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label for="doctor" class="block font-medium mb-1">Bác sĩ</label>
            <input type="text" id="doctor" name="doctor" value="{{ $appointment->doctor->name ?? 'Chưa chọn' }}" class="w-full border rounded px-3 py-2" readonly>
            <small class="text-gray-500">Nếu muốn thay đổi bác sĩ, vui lòng liên hệ admin.</small>
        </div>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">
            Gửi yêu cầu sửa
        </button>
        <a href="{{ route('appointments.index') }}" class="ml-4 text-gray-600 hover:text-gray-800">Hủy</a>
    </form>
</div>
@endsection
