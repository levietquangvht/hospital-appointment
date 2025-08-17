@extends('layouts.app')
@section('title', 'Lịch khám đã đặt')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-2xl font-semibold mb-6">📋 Danh sách lịch khám</h2>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md shadow">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white rounded shadow border">
        <table class="min-w-full table-auto">
            <thead class="bg-gray-100 text-gray-700 uppercase text-sm font-medium">
                <tr>
                    <th class="p-3 text-left w-12">#</th>
                    <th class="p-3 text-left">Họ tên</th>
                    <th class="p-3 text-left">SĐT</th>
                    <th class="p-3 text-left">Ngày hẹn</th>
                    <th class="p-3 text-left">Chuyên khoa</th>
                    <th class="p-3 text-left">Bác sĩ</th>
                    <th class="p-3 text-left w-32">Trạng thái</th>
                    <th class="p-3 text-left w-48">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-sm text-gray-600">
                @forelse($appointments as $a)
                    @php
                        $statusColors = [
                            'pending'          => 'bg-yellow-100 text-yellow-800',
                            'confirmed'        => 'bg-green-100 text-green-800',
                            'cancelled'        => 'bg-red-100 text-red-800',
                            'edit_requested'   => 'bg-blue-100 text-blue-800',
                            'cancel_requested' => 'bg-red-200 text-red-900',
                        ];
                        $colorClass = $statusColors[$a->status] ?? 'bg-gray-100 text-gray-700';
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="p-3">{{ $loop->iteration + $appointments->firstItem() - 1 }}</td>
                        <td class="p-3 font-medium text-gray-900">{{ $a->name }}</td>
                        <td class="p-3">{{ $a->phone }}</td>
                        <td class="p-3">{{ $a->formatted_date ?? '—' }}</td>
                        <td class="p-3">{{ $a->department }}</td>
                        <td class="p-3">{{ $a->doctor->name ?? 'Chưa chọn bác sĩ' }}</td>
                        <td class="p-3">
                            <span class="inline-block px-2 py-1 rounded text-xs font-semibold {{ $colorClass }}">
                                {{ $a->status_label }}
                            </span>
                        </td>
                        <td class="p-3 space-x-2 whitespace-nowrap">
                            {{-- Link xem chi tiết tùy role --}}
                            <a href="{{ auth()->check() && auth()->user()->role === 'admin' 
                                ? route('admin.appointments.show', $a->id) 
                                : route('appointments.show', $a->id) }}"
                               class="text-indigo-600 hover:text-indigo-800" title="Xem chi tiết">
                               Xem
                            </a>

                            @auth
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.appointments.edit', $a->id) }}" class="text-blue-600 hover:text-blue-800" title="Chỉnh sửa lịch khám">Sửa</a>

                                    <form action="{{ route('admin.appointments.destroy', $a->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xoá lịch khám này?');" aria-label="Xóa lịch khám">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" title="Xóa lịch khám">Xóa</button>
                                    </form>

                                    @if($a->status === 'pending')
                                        <form action="{{ route('admin.appointments.confirm', $a->id) }}" method="POST" class="inline-block" aria-label="Xác nhận lịch khám">
                                            @csrf
                                            <button type="submit" class="text-green-600 hover:text-green-800" title="Xác nhận lịch khám">Xác nhận</button>
                                        </form>
                                    @endif
                                @else
                                    <form action="{{ route('appointments.requestEdit', $a->id) }}" method="POST" class="inline-block" aria-label="Yêu cầu sửa lịch khám">
                                        @csrf
                                        <button type="submit" class="text-blue-600 hover:text-blue-800" title="Yêu cầu sửa lịch khám">Yêu cầu sửa</button>
                                    </form>

                                    <form action="{{ route('appointments.requestCancel', $a->id) }}" method="POST" class="inline-block" aria-label="Yêu cầu hủy lịch khám">
                                        @csrf
                                        <button type="submit" class="text-red-600 hover:text-red-800" title="Yêu cầu hủy lịch khám">Yêu cầu hủy</button>
                                    </form>
                                @endif
                            @endauth
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-6 text-center text-gray-500 italic">Không có lịch khám nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $appointments->links() }}
    </div>
</div>
@endsection
