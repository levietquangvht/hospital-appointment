<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    /**
     * Xem danh sách tất cả lịch hẹn (chỉ admin).
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Xem chi tiết một lịch hẹn.
     * Cho phép nếu là chủ lịch hẹn hoặc admin.
     */
    public function view(User $user, Appointment $appointment): bool
    {
        return $user->id === $appointment->user_id || $user->hasRole('admin');
    }

    /**
     * Tạo lịch hẹn - tất cả người dùng đã đăng nhập đều được phép.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Cập nhật lịch hẹn - chỉ admin được phép.
     */
    public function update(User $user, Appointment $appointment): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Xoá lịch hẹn - chỉ admin được phép.
     */
    public function delete(User $user, Appointment $appointment): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Khôi phục lịch hẹn (nếu dùng soft deletes).
     * Chỉ admin được phép.
     */
    public function restore(User $user, Appointment $appointment): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Xoá vĩnh viễn - chỉ admin.
     */
    public function forceDelete(User $user, Appointment $appointment): bool
    {
        return $user->hasRole('admin');
    }
}
