@extends('layouts.app')

@section('title', 'Đặt lịch khám')

@section('content')
<div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow-md border border-gray-200" role="region" aria-labelledby="page-title">
    <h2 id="page-title" class="text-2xl font-semibold text-blue-700 mb-6 text-center" role="heading" aria-level="2">📝 Đặt lịch khám bệnh</h2>

    {{-- Thông báo thành công --}}
    @if (session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-800 rounded shadow" role="alert" aria-live="polite">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('appointments.store') }}" class="space-y-5" novalidate>
        @csrf

        {{-- Họ tên --}}
        <x-input-field label="Họ tên *" name="name" type="text" value="{{ old('name') }}" required placeholder="Nhập họ tên" />

        {{-- Số điện thoại --}}
        <x-input-field label="Số điện thoại *" name="phone" type="text" value="{{ old('phone') }}" required placeholder="Nhập số điện thoại" />

        {{-- Email --}}
        <x-input-field label="Email" name="email" type="email" value="{{ old('email') }}" placeholder="Nhập email (không bắt buộc)" />

        {{-- Ngày hẹn --}}
        <x-input-field label="Ngày hẹn *" name="appointment_date" type="date" value="{{ old('appointment_date') }}" required min="{{ date('Y-m-d') }}" />

        {{-- Chuyên khoa (load động) --}}
        <div>
            <label for="department" class="block text-sm font-medium text-gray-700 mb-1">Chuyên khoa *</label>
            <select id="department" name="department" required
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">-- Chọn chuyên khoa --</option>
                @foreach ($departments as $dept)
                    <option value="{{ $dept }}" {{ old('department') == $dept ? 'selected' : '' }}>
                        {{ $dept }}
                    </option>
                @endforeach
            </select>
            @error('department')
                <p class="text-red-600 text-sm mt-1" role="alert">⚠️ {{ $message }}</p>
            @enderror
        </div>

        {{-- Bác sĩ --}}
        <div>
            <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-1">Chọn bác sĩ *</label>
            <select id="doctor_id" name="doctor_id" required
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">-- Chọn bác sĩ --</option>
            </select>
            <p id="doctor_loading" class="text-gray-500 text-sm mt-1 hidden" aria-live="polite">⏳ Đang tải danh sách bác sĩ...</p>
            @error('doctor_id')
                <p class="text-red-600 text-sm mt-1" role="alert">⚠️ {{ $message }}</p>
            @enderror
        </div>

        {{-- Ghi chú --}}
        <div>
            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Ghi chú</label>
            <textarea id="notes" name="notes" rows="3" placeholder="Ghi chú thêm..."
                      class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes') }}</textarea>
            @error('notes')
                <p class="text-red-600 text-sm mt-1" role="alert">⚠️ {{ $message }}</p>
            @enderror
        </div>

        {{-- Submit --}}
        <div class="text-center">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-full transition duration-200 shadow">
                📤 Gửi đặt lịch
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const departmentSelect = document.getElementById('department');
    const doctorSelect = document.getElementById('doctor_id');
    const loadingText = document.getElementById('doctor_loading');

    const oldDoctorId = @json(old('doctor_id'));

    async function loadDoctors(department, selectedDoctor = null) {
        doctorSelect.innerHTML = '<option value="">-- Chọn bác sĩ --</option>';
        if (!department) return;

        loadingText.classList.remove('hidden');

        try {
            const url = `{{ route('api.doctors.byDepartment') }}?department=${encodeURIComponent(department)}`;
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();

            if (result.status !== 'success' || !Array.isArray(result.data) || result.data.length === 0) {
                doctorSelect.innerHTML = '<option value="">Không tìm thấy bác sĩ</option>';
                return;
            }

            result.data.forEach(({ id, name }) => {
                const isSelected = selectedDoctor && parseInt(selectedDoctor) === id;
                const option = new Option(name, id, isSelected, isSelected);
                doctorSelect.add(option);
            });

        } catch (error) {
            doctorSelect.innerHTML = '<option value="">Không thể tải danh sách bác sĩ</option>';
            console.error('Lỗi fetch danh sách bác sĩ:', error);
        } finally {
            loadingText.classList.add('hidden');
        }
    }

    // Load nếu đã có chuyên khoa và bác sĩ chọn cũ
    if (departmentSelect.value) {
        loadDoctors(departmentSelect.value, oldDoctorId);
    }

    // Load lại khi đổi chuyên khoa
    departmentSelect.addEventListener('change', () => {
        loadDoctors(departmentSelect.value);
    });
});
</script>
@endpush
