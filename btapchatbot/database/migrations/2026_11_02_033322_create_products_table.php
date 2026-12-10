<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // Khóa chính tự tăng
            $table->string('name'); // Tên sản phẩm (chuỗi ngắn)
            $table->text('description')->nullable(); // Mô tả chi tiết (cho phép rỗng)
            $table->decimal('price', 10, 2); // Giá tiền (tối đa 10 chữ số, 2 số thập phân)
            $table->integer('stock')->default(0); // Số lượng tồn kho (mặc định = 0)
            $table->timestamps(); // Tự động tạo created_at và updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
