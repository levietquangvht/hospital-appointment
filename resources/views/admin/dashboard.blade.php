@extends('layouts.app')
@section('title', 'Trang quản trị')

@section('content')
<div class="max-w-6xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow-md border border-gray-200">
    <h1 class="text-3xl font-bold text-blue-700 mb-8 text-center">📊 Bảng điều khiển Quản trị</h1>

    {{-- Thống kê tổng quát --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        <div class="bg-blue-100 border-l-4 border-blue-500 p-6 rounded shadow">
            <h2 class="text-lg font-semibold text-blue-700">👥 Tổng số người dùng</h2>
            <p class="text-3xl font-bold mt-2">{{ $userCount }}</p>
        </div>
        <div class="bg-green-100 border-l-4 border-green-500 p-6 rounded shadow">
            <h2 class="text-lg font-semibold text-green-700">📅 Tổng số lịch hẹn</h2>
            <p class="text-3xl font-bold mt-2">{{ $appointmentCount }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
        {{-- Người dùng mới --}}
        <div>
            <h3 class="text-xl font-semibold text-gray-700 mb-4">🆕 10 người dùng mới nhất</h3>
            <table class="w-full border bg-white text-sm shadow">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">#</th>
                        <th class="p-3 text-left">Họ tên</th>
                        <th class="p-3 text-left">Email</th>
                        <th class="p-3 text-left">Ngày tạo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="p-3">{{ $index + 1 }}</td>
                            <td class="p-3">{{ $user->name }}</td>
                            <td class="p-3">{{ $user->email }}</td>
                            <td class="p-3">{{ $user->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-4 text-center text-gray-500">Không có dữ liệu</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Lịch hẹn gần đây --}}
        <div>
            <h3 class="text-xl font-semibold text-gray-700 mb-4">🗓️ 10 lịch hẹn gần đây</h3>
            <table class="w-full border bg-white text-sm shadow">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">#</th>
                        <th class="p-3 text-left">Họ tên</th>
                        <th class="p-3 text-left">SĐT</th>
                        <th class="p-3 text-left">Ngày</th>
                        <th class="p-3 text-left">Chuyên khoa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $index => $a)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="p-3">{{ $index + 1 }}</td>
                            <td class="p-3">{{ $a->name }}</td>
                            <td class="p-3">{{ $a->phone }}</td>
                            <td class="p-3">{{ \Carbon\Carbon::parse($a->appointment_date)->format('d/m/Y') }}</td>
                            <td class="p-3">{{ $a->department }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-gray-500">Không có lịch hẹn nào</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
