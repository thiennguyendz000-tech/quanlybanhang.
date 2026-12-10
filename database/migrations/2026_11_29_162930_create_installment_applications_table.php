<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('installment_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_code')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_email')->nullable();
            $table->string('installment_type'); // credit_card, finance_company
            $table->string('bank_name');
            $table->unsignedTinyInteger('term_months'); // 3, 6, 9, 12
            $table->unsignedTinyInteger('prepay_percent')->default(0); // 0, 20, 30, 50
            $table->decimal('product_price', 15, 2)->default(0);
            $table->decimal('prepay_amount', 15, 2)->default(0);
            $table->decimal('loan_amount', 15, 2)->default(0);
            $table->decimal('monthly_amount', 15, 2)->default(0);
            $table->decimal('cashback_amount', 15, 2)->default(0);
            $table->string('status')->default('pending'); // pending, approved, completed, cancelled
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('installment_applications');
    }
};
