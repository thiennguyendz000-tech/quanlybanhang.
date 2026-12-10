<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_verifications', function (Blueprint $table) {
            $table->id();
            $table->string('verification_code')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('full_name');
            $table->string('phone');
            $table->string('email');
            $table->string('school_name');
            $table->string('student_id_code');
            $table->unsignedSmallInteger('graduation_year');
            $table->string('student_card_path')->nullable();
            $table->unsignedTinyInteger('discount_percent')->default(10);
            $table->string('status')->default('approved'); // pending, approved, rejected
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_verifications');
    }
};
