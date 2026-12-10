<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstallmentApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_code',
        'user_id',
        'product_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'installment_type',
        'bank_name',
        'term_months',
        'prepay_percent',
        'product_price',
        'prepay_amount',
        'loan_amount',
        'monthly_amount',
        'cashback_amount',
        'status',
        'note',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'term_months' => 'integer',
            'prepay_percent' => 'integer',
            'product_price' => 'decimal:2',
            'prepay_amount' => 'decimal:2',
            'loan_amount' => 'decimal:2',
            'monthly_amount' => 'decimal:2',
            'cashback_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getInstallmentTypeLabelAttribute(): string
    {
        return $this->installment_type === 'credit_card'
            ? 'Thẻ tín dụng 0% lãi suất'
            : 'Công ty tài chính (CCCD)';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Chờ duyệt hồ sơ',
            'approved' => 'Đã duyệt trả góp 0%',
            'completed' => 'Đã hoàn tất hợp đồng',
            'cancelled' => 'Đã hủy',
            default => 'Chờ xử lý',
        };
    }
}
