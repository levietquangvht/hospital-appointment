<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Vì middleware kiểm soát quyền rồi, nên trả về true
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
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'             => 'Vui lòng nhập họ tên.',
            'phone.required'            => 'Vui lòng nhập số điện thoại.',
            'phone.regex'               => 'Số điện thoại không hợp lệ (chỉ gồm 9–15 chữ số).',
            'email.email'               => 'Email không hợp lệ.',
            'email.max'                 => 'Email không được vượt quá 255 ký tự.',
            'appointment_date.required' => 'Vui lòng chọn ngày hẹn.',
            'appointment_date.after_or_equal' => 'Ngày hẹn phải từ hôm nay trở đi.',
            'department.required'       => 'Vui lòng chọn chuyên khoa.',
            'doctor_id.exists'          => 'Bác sĩ không tồn tại.',
        ];
    }
}
