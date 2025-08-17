@extends('layouts.app')

@section('title', 'Chi tiết lịch hẹn')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-md border border-gray-200">
    <h2 class="text-2xl font-bold text-blue-700 mb-6 text-center">📄 Chi tiết lịch hẹn</h2>

    {{-- Thông tin chung --}}
    <section class="space-y-4 text-gray-800">
        <p><strong>👤 Họ tên:</strong> {{ $appointment->name }}</p>
        <p><strong>📞 Số điện thoại:</strong> {{ $appointment->phone }}</p>
        
        @isset($appointment->email)
            <p><strong>📧 Email:</strong> {{ $appointment->email }}</p>
        @endisset

        <p><strong>📅 Ngày hẹn:</strong> {{ optional($appointment->appointment_date)->format('d/m/Y') ?? '—' }}</p>
        <p><strong>🏥 Chuyên khoa:</strong> {{ $appointment->department }}</p>

        <p>
            <strong>📌 Trạng thái:</strong> {{ ucfirst($appointment->status) }}
        </p>

        @isset($appointment->notes)
            <p><strong>📝 Ghi chú:</strong> {{ $appointment->notes }}</p>
        @endisset
    </section>

    {{-- Lịch sử thay đổi --}}
    <section class="mt-8">
        <h3 class="text-lg font-semibold mb-3">📜 Lịch sử thay đổi</h3>

        @forelse($appointment->histories as $history)
            <div class="py-2 border-b border-gray-200 last:border-b-0">
                <span class="font-semibold">{{ optional($history->created_at)->format('d/m/Y H:i') }}</span> — 
                {{ $history->action }}
                @isset($history->notes)
                    <span class="text-gray-600">({{ $history->notes }})</span>
                @endisset
                @isset($history->user)
                    <span class="text-gray-400">({{ $history->user->name ?? 'Không xác định' }})</span>
                @endisset
            </div>
        @empty
            <p class="text-gray-500 italic">Chưa có lịch sử thay đổi.</p>
        @endforelse
    </section>

    {{-- Nút yêu cầu sửa --}}
    @if ($appointment->status != 'cancelled' && !$appointment->request_edit_sent && Auth::id() === $appointment->user_id)
        <section class="mt-8 text-center">
            <a href="{{ route('appointments.showRequestEditForm', $appointment->id) }}" 
               class="inline-block px-6 py-3 bg-yellow-500 hover:bg-yellow-600 text-white rounded-full shadow transition"
               aria-label="Yêu cầu sửa lịch hẹn">
               ✏️ Yêu cầu sửa lịch hẹn
            </a>
        </section>
    @endif

    {{-- Nút quay lại --}}
    <div class="mt-8 text-center">
        <a href="{{ url()->previous() }}" 
           class="inline-block px-6 py-3 bg-gray-200 hover:bg-gray-300 rounded-full shadow transition"
           aria-label="Quay lại trang trước">
           ← Quay lại
        </a>
    </div>
</div>
@endsection
