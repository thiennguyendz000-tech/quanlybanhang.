<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trade_in_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_code')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('target_product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('device_category'); // phone, laptop, tablet, watch
            $table->string('device_name');
            $table->string('storage')->nullable();
            $table->string('condition_grade'); // grade_1, grade_2, grade_3, grade_4
            $table->unsignedTinyInteger('battery_health')->nullable();
            $table->decimal('estimated_value', 15, 2)->default(0);
            $table->decimal('subsidy_amount', 15, 2)->default(0);
            $table->decimal('total_trade_in_credit', 15, 2)->default(0);
            $table->string('status')->default('pending'); // pending, appraised, approved, completed, cancelled
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trade_in_requests');
    }
};
