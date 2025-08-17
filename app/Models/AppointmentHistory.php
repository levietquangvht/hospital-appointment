<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppointmentHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id', // ID của lịch hẹn
        'action',         // Hành động: created, updated, confirmed, cancelled,...
        'note',           // Ghi chú thay đổi
        'changed_by',     // ID của user thực hiện thay đổi
    ];

    /**
     * Lịch hẹn liên quan.
     */
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    /**
     * Người thay đổi lịch hẹn.
     */
    public function changedByUser()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
