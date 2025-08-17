@extends('layouts.app')

@section('title', 'Quản lý lịch hẹn')

@section('content')
<div class="max-w-6xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow-md border border-gray-200">

    <h1 class="text-3xl font-bold text-blue-700 mb-8 text-center">📋 Danh sách lịch hẹn</h1>

    @if(session('success'))
        <div class="mb-4 p-4 text-green-800 bg-green-200 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border bg-white text-sm shadow">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left border">#</th>
                <th class="p-3 text-left border">Tên bệnh nhân</th>
                <th class="p-3 text-left border">SĐT</th>
                <th class="p-3 text-left border">Ngày hẹn</th>
                <th class="p-3 text-left border">Chuyên khoa</th>
                <th class="p-3 text-left border">Trạng thái</th>
                <th class="p-3 text-left border">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $index => $appointment)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3 border">{{ $index + 1 }}</td>
                    <td class="p-3 border">{{ $appointment->name }}</td>
                    <td class="p-3 border">{{ $appointment->phone }}</td>
                    <td class="p-3 border">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') }}</td>
                    <td class="p-3 border">{{ $appointment->department }}</td>
                    <td class="p-3 border">{{ ucfirst($appointment->status) }}</td>
                    <td class="p-3 border">
                        <a href="{{ route('admin.appointments.show', $appointment) }}" class="text-blue-600 hover:underline mr-2">Xem</a>
                        <a href="{{ route('admin.appointments.edit', $appointment) }}" class="text-green-600 hover:underline mr-2">Sửa</a>
                        <form action="{{ route('admin.appointments.destroy', $appointment) }}" method="POST" class="inline" onsubmit="return confirm('Bạn chắc chắn muốn xóa?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-4 text-center text-gray-500">Chưa có lịch hẹn nào.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-6">
        {{ $appointments->links() }}
    </div>
</div>
@endsection
