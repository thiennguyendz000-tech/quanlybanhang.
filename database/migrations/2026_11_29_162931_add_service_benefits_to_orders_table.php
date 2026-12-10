<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'discount_amount')) {
                $table->decimal('discount_amount', 15, 2)->default(0)->after('shipping_fee');
            }
            if (! Schema::hasColumn('orders', 'trade_in_credit')) {
                $table->decimal('trade_in_credit', 15, 2)->default(0)->after('discount_amount');
            }
            if (! Schema::hasColumn('orders', 'trade_in_request_id')) {
                $table->foreignId('trade_in_request_id')->nullable()->after('trade_in_credit')->constrained('trade_in_requests')->nullOnDelete();
            }
            if (! Schema::hasColumn('orders', 'student_verification_id')) {
                $table->foreignId('student_verification_id')->nullable()->after('trade_in_request_id')->constrained('student_verifications')->nullOnDelete();
            }
            if (! Schema::hasColumn('orders', 'installment_info')) {
                $table->json('installment_info')->nullable()->after('student_verification_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'installment_info')) {
                $table->dropColumn('installment_info');
            }
            if (Schema::hasColumn('orders', 'student_verification_id')) {
                $table->dropConstrainedForeignId('student_verification_id');
            }
            if (Schema::hasColumn('orders', 'trade_in_request_id')) {
                $table->dropConstrainedForeignId('trade_in_request_id');
            }
            if (Schema::hasColumn('orders', 'trade_in_credit')) {
                $table->dropColumn('trade_in_credit');
            }
            if (Schema::hasColumn('orders', 'discount_amount')) {
                $table->dropColumn('discount_amount');
            }
        });
    }
};
