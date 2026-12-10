<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    protected $appends = [
        'product_count',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Thuộc tính accessor product_count tương thích với câu lệnh SQL: COUNT(p.id) AS product_count
     */
    public function getProductCountAttribute(): int
    {
        return (int) ($this->attributes['product_count'] ?? $this->attributes['products_count'] ?? 0);
    }
}
