<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Vì route đã dùng middleware 'role:admin', bạn có thể return true
        return true;
    }

    public function rules(): array
    {
        return [
            'name'             => 'required|string|max:255',
            'phone'            => 'required|regex:/^[0-9]{9,15}$/',
            'email'            => 'nullable|email|max:255',
            'appointment_date' => 'required|date|after_or_equal:today',
            'department'       => 'required|string|max:255',
            'doctor_id'        => 'nullable|exists:doctors,id',
            'notes'            => 'nullable|string|max:1000',
            'status'           => 'required|in:pending,confirmed,cancelled',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'             => 'Vui lòng nhập họ tên.',
            'phone.required'            => 'Vui lòng nhập số điện thoại.',
            'phone.regex'               => 'Số điện thoại không hợp lệ (chỉ gồm 9–15 chữ số).',
            'email.email'               => 'Email không hợp lệ.',
            'appointment_date.required' => 'Vui lòng chọn ngày hẹn.',
            'appointment_date.after_or_equal' => 'Ngày hẹn phải từ hôm nay trở đi.',
            'department.required'       => 'Vui lòng chọn chuyên khoa.',
            'doctor_id.exists'          => 'Bác sĩ không tồn tại.',
            'status.required'           => 'Vui lòng chọn trạng thái.',
            'status.in'                 => 'Trạng thái không hợp lệ.',
        ];
    }
}
