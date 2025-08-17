@extends('layouts.app')

@section('title', 'Chỉnh sửa lịch khám')

@section('content')
@php
    $isAdmin = Auth::check() && Auth::user()->hasRole('admin');
    $formAction = $isAdmin 
        ? route('admin.appointments.update', $appointment->id) 
        : route('appointments.update', $appointment->id);

    $backRoute = $isAdmin 
        ? route('admin.appointments.index') 
        : route('appointments.index');
@endphp

<div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow-md border border-gray-200">
    <h2 class="text-2xl font-semibold text-blue-700 mb-6 text-center">✏️ Chỉnh sửa lịch khám</h2>

    {{-- Thông báo thành công --}}
    @if (session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-800 rounded shadow flex items-center gap-2">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Hiển thị lỗi --}}
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-100 text-red-700 rounded shadow">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @unless($isAdmin)
        <div class="mb-4 text-sm text-gray-500 italic">
            🔒 Bạn không có quyền chỉnh sửa thông tin lịch hẹn.
        </div>
    @endunless

    <form method="POST" action="{{ $formAction }}" class="space-y-5" novalidate>
        @csrf
        @method('PUT')

        {{-- Họ tên --}}
        <x-input-field label="Họ tên *" name="name" type="text"
            value="{{ old('name', $appointment->name) }}"
            required placeholder="Nhập họ tên"
            :readonly="!$isAdmin" />

        {{-- Số điện thoại --}}
        <x-input-field label="Số điện thoại *" name="phone" type="text"
            value="{{ old('phone', $appointment->phone) }}"
            required pattern="[0-9]{9,15}" placeholder="VD: 0901234567"
            :readonly="!$isAdmin" />

        {{-- Email --}}
        <x-input-field label="Email" name="email" type="email"
            value="{{ old('email', $appointment->email) }}"
            placeholder="example@email.com"
            :readonly="!$isAdmin" />

        {{-- Ngày hẹn --}}
        <x-input-field label="Ngày hẹn *" name="appointment_date" type="date"
            value="{{ old('appointment_date', optional($appointment->appointment_date)->format('Y-m-d')) }}"
            required min="{{ date('Y-m-d') }}"
            :readonly="!$isAdmin" />

        {{-- Chuyên khoa --}}
        <div>
            <label for="department" class="block text-sm font-medium text-gray-700 mb-1">Chuyên khoa *</label>
            <select id="department" name="department"
                {{ $isAdmin ? '' : 'readonly' }}
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 @unless($isAdmin) bg-gray-100 text-gray-500 cursor-not-allowed @endunless">
                <option value="" disabled {{ old('department', $appointment->department) ? '' : 'selected' }}>-- Chọn chuyên khoa --</option>
                @foreach ($departments as $dept)
                    <option value="{{ $dept }}" {{ old('department', $appointment->department) === $dept ? 'selected' : '' }}>
                        {{ $dept }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Bác sĩ (chỉ admin) --}}
        @if($isAdmin)
        <div>
            <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-1">Bác sĩ *</label>
            <select id="doctor_id" name="doctor_id"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">-- Chọn bác sĩ --</option>
                @foreach ($doctors as $doc)
                    <option value="{{ $doc->id }}" {{ old('doctor_id', $appointment->doctor_id) == $doc->id ? 'selected' : '' }}>
                        {{ $doc->name }} ({{ $doc->department }})
                    </option>
                @endforeach
            </select>
        </div>
        @endif

        {{-- Ghi chú --}}
        <div>
            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Ghi chú</label>
            <textarea id="notes" name="notes" rows="3" placeholder="Nhập ghi chú nếu có"
                {{ $isAdmin ? '' : 'readonly' }}
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 @unless($isAdmin) bg-gray-100 text-gray-500 cursor-not-allowed @endunless">{{ old('notes', $appointment->notes) }}</textarea>
        </div>

        {{-- Trạng thái --}}
        @if($isAdmin)
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
            <select id="status" name="status"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="pending" {{ old('status', $appointment->status) === 'pending' ? 'selected' : '' }}>⏳ Chờ xác nhận</option>
                <option value="confirmed" {{ old('status', $appointment->status) === 'confirmed' ? 'selected' : '' }}>✅ Đã xác nhận</option>
                <option value="cancelled" {{ old('status', $appointment->status) === 'cancelled' ? 'selected' : '' }}>❌ Đã hủy</option>
            </select>
        </div>
        @endif

        {{-- Nút submit và quay lại --}}
        <div class="flex items-center justify-between pt-4">
            <a href="{{ $backRoute }}" class="text-gray-600 hover:underline">⬅ Quay lại</a>
            @if($isAdmin)
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-full transition duration-200 shadow">
                    💾 Cập nhật
                </button>
            @endif
        </div>
    </form>
</div>
@endsection
