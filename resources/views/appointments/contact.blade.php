@extends('layouts.app')
@section('title', 'Liên hệ')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow border border-gray-200">
    <h2 class="text-2xl font-bold text-blue-700 mb-4">📞 Liên hệ với chúng tôi</h2>

    <p class="mb-4 text-gray-700">
        Cảm ơn bạn đã quan tâm đến hệ thống đặt lịch khám bệnh trực tuyến của chúng tôi. Chúng tôi cung cấp dịch vụ:
    </p>

    <ul class="list-disc list-inside text-gray-800 mb-4">
        <li>Đặt lịch khám online không cần chờ đợi</li>
        <li>Lựa chọn chuyên khoa và thời gian phù hợp</li>
        <li>Nhận xác nhận lịch qua email hoặc điện thoại</li>
        <li>Hỗ trợ khách hàng 24/7 qua hotline và Zalo</li>
    </ul>

    <p class="text-gray-700">
        📧 Email: <a href="mailto:hotro@benhvienbooking.vn" class="text-blue-600 hover:underline">hotro@benhvienbooking.vn</a><br>
        ☎️ Hotline: <span class="font-semibold text-red-600">1900 123 456</span><br>
        🕒 Thời gian làm việc: 7h - 21h mỗi ngày
    </p>
</div>
@endsection
