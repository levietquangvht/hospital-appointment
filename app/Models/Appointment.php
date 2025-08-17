<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    // Các trạng thái lịch hẹn
    public const STATUS_PENDING          = 'pending';
    public const STATUS_CONFIRMED        = 'confirmed';
    public const STATUS_CANCELLED        = 'cancelled';
    public const STATUS_EDIT_REQUESTED   = 'edit_requested';
    public const STATUS_CANCEL_REQUESTED = 'cancel_requested';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'appointment_date',
        'department',
        'doctor_id',
        'user_id', // Lưu user tạo lịch
        'notes',
        'status',
    ];

    protected $casts = [
        'appointment_date' => 'datetime',
    ];

    // Quan hệ: 1 lịch hẹn có nhiều lịch sử
    public function histories()
    {
        return $this->hasMany(AppointmentHistory::class);
    }

    // Quan hệ: Lịch hẹn thuộc về 1 bác sĩ
// App\Models\Appointment.php
public function doctor()
{
    return $this->belongsTo(Doctor::class, 'doctor_id');
}


    // Quan hệ: Lịch hẹn thuộc về 1 user (người tạo lịch)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessor: định dạng ngày dd/mm/YYYY
    public function getFormattedDateAttribute()
    {
        return $this->appointment_date
            ? $this->appointment_date->format('d/m/Y')
            : null;
    }

    // Accessor: trả về nhãn trạng thái đẹp
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            self::STATUS_PENDING          => '⏳ Chờ xác nhận',
            self::STATUS_CONFIRMED        => '✅ Đã xác nhận',
            self::STATUS_CANCELLED        => '❌ Đã hủy',
            self::STATUS_EDIT_REQUESTED   => '✏️ Yêu cầu sửa',
            self::STATUS_CANCEL_REQUESTED => '🗑 Yêu cầu hủy',
            default                      => 'Không xác định',
        };
    }

    // Scope lọc trạng thái
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }
}
