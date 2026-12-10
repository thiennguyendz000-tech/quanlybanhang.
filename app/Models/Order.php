<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'shipping_address',
        'total_amount',
        'shipping_fee',
        'discount_amount',
        'trade_in_credit',
        'trade_in_request_id',
        'student_verification_id',
        'installment_info',
        'payment_method',
        'status',
        'stock_deducted',
        'note',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'trade_in_credit' => 'decimal:2',
        'installment_info' => 'array',
        'stock_deducted' => 'boolean',
    ];

    protected $appends = [
        'payment_method_text',
        'subtotal',
    ];

    protected static function booted(): void
    {
        static::updating(function (Order $order) {
            if ($order->isDirty('status')) {
                $order->syncStockForStatus($order->status);
            }
        });

        static::deleting(function (Order $order) {
            if ($order->stock_deducted) {
                $order->restoreStock();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function tradeInRequest()
    {
        return $this->belongsTo(TradeInRequest::class);
    }

    public function studentVerification()
    {
        return $this->belongsTo(StudentVerification::class);
    }

    /**
     * Tự động trừ tồn kho các sản phẩm trong đơn hàng
     */
    public function deductStock(): bool
    {
        if ($this->stock_deducted) {
            return false;
        }

        $this->loadMissing('items');
        foreach ($this->items as $item) {
            if ($item->product_id && $item->quantity > 0) {
                $product = Product::where('id', $item->product_id)->lockForUpdate()->first();
                if ($product) {
                    $newStock = max(0, (int) $product->stock - (int) $item->quantity);
                    $product->update(['stock' => $newStock]);
                }
            }
        }

        $this->stock_deducted = true;

        return true;
    }

    /**
     * Tự động hoàn lại tồn kho cho các sản phẩm trong đơn hàng
     */
    public function restoreStock(): bool
    {
        if (! $this->stock_deducted) {
            return false;
        }

        $this->loadMissing('items');
        foreach ($this->items as $item) {
            if ($item->product_id && $item->quantity > 0) {
                Product::where('id', $item->product_id)->increment('stock', $item->quantity);
            }
        }

        $this->stock_deducted = false;

        return true;
    }

    /**
     * Đồng bộ số lượng tồn kho theo trạng thái đơn hàng
     */
    public function syncStockForStatus(?string $targetStatus = null): void
    {
        $status = $targetStatus ?? $this->status;

        if (in_array($status, ['processing', 'completed'])) {
            $this->deductStock();
        } elseif ($status === 'cancelled') {
            $this->restoreStock();
        }
    }

    /**
     * Tên phương thức thanh toán hiển thị thân thiện
     */
    public function getPaymentMethodTextAttribute(): string
    {
        $method = mb_strtolower($this->payment_method ?? 'cod', 'UTF-8');
        if ($method === 'installment') {
            return 'Trả góp 0% lãi suất';
        }
        if ($method === 'momo') {
            return 'Ví MoMo';
        }
        if ($method === 'vnpay') {
            return 'VNPAY';
        }
        if (str_contains($method, 'chuyển') || str_contains($method, 'chuyen') || str_contains($method, 'transfer') || str_contains($method, 'bank')) {
            return 'Chuyển khoản';
        }

        return 'COD (Thanh toán khi nhận hàng)';
    }

    /**
     * Tổng tiền hàng (trước khi cộng phí ship)
     */
    public function getSubtotalAttribute(): float
    {
        $itemsSum = $this->items->sum('total_price');
        if ($itemsSum > 0) {
            return (float) $itemsSum;
        }

        return max(0, (float) $this->total_amount - (float) ($this->shipping_fee ?? 0));
    }
}
