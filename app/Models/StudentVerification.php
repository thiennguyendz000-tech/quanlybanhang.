<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'verification_code',
        'user_id',
        'full_name',
        'phone',
        'email',
        'school_name',
        'student_id_code',
        'graduation_year',
        'student_card_path',
        'discount_percent',
        'status',
        'verified_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'graduation_year' => 'integer',
            'discount_percent' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'approved' => 'Đã kích hoạt S-Student',
            'pending' => 'Chờ xác minh',
            'rejected' => 'Từ chối',
            default => 'Chờ xử lý',
        };
    }
}
