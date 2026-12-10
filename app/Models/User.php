<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'phone', 'address'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
    ];

    /**
     * Khai báo kiểu ép dữ liệu tự động
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Hàm kiểm tra nhanh: Người dùng có phải là Quản trị viên (Admin) không?
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Hàm kiểm tra nhanh: Người dùng có phải là Nhân viên (Staff) không?
     */
    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    /**
     * Kiểm tra người dùng có thuộc đội ngũ vận hành (Nhân viên hoặc Quản trị viên) không?
     */
    public function isStaffOrAdmin(): bool
    {
        return in_array($this->role, ['staff', 'admin'], true);
    }

    /**
     * Hàm kiểm tra linh hoạt: Người dùng có thuộc một trong các vai trò được
truyền vào hay không?
     * Sử dụng kỹ thuật variadic arguments (...$roles) của PHP
     */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function tradeInRequests()
    {
        return $this->hasMany(TradeInRequest::class);
    }

    public function studentVerification()
    {
        return $this->hasOne(StudentVerification::class)->latestOfMany();
    }

    public function installmentApplications()
    {
        return $this->hasMany(InstallmentApplication::class);
    }
}
