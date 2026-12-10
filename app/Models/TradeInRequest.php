<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TradeInRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_code',
        'user_id',
        'target_product_id',
        'customer_name',
        'customer_phone',
        'device_category',
        'device_name',
        'storage',
        'condition_grade',
        'battery_health',
        'estimated_value',
        'subsidy_amount',
        'total_trade_in_credit',
        'status',
        'note',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'estimated_value' => 'decimal:2',
            'subsidy_amount' => 'decimal:2',
            'total_trade_in_credit' => 'decimal:2',
            'battery_health' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function targetProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'target_product_id');
    }

    public function getConditionLabelAttribute(): string
    {
        return match ($this->condition_grade) {
            'grade_1' => 'Loại 1 - Đẹp như mới (99%)',
            'grade_2' => 'Loại 2 - Trầy xước nhẹ',
            'grade_3' => 'Loại 3 - Cấn móp nhẹ / Pin yếu',
            'grade_4' => 'Loại 4 - Lỗi màn / Hư hỏng nhẹ',
            default => 'Chưa phân loại',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Chờ thẩm định',
            'appraised' => 'Đã báo giá',
            'approved' => 'Đã duyệt thu cũ',
            'completed' => 'Đã hoàn tất đổi mới',
            'cancelled' => 'Đã hủy',
            default => 'Chờ xử lý',
        };
    }
}
