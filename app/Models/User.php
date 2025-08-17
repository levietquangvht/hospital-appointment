<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Lưu role dưới dạng chuỗi (vd: 'admin', 'user', ...)
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Kiểm tra user có thuộc role được chỉ định hay không.
     *
     * @param  string|array  $role
     * @return bool
     */
    public function hasRole(string|array $role): bool
    {
        $userRole = strtolower($this->role);

        if (is_array($role)) {
            $roles = array_map('strtolower', $role);
            return in_array($userRole, $roles, true);
        }

        return $userRole === strtolower($role);
    }

    /**
     * Thuộc tính ảo để kiểm tra xem user có phải admin hay không.
     *
     * @return bool
     */
    public function getIsAdminAttribute(): bool
    {
        return strtolower($this->role) === 'admin';
    }
}
