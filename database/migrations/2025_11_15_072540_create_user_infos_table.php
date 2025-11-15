<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('user_infos', function (Blueprint $table) {
            $table->id();

            // Liên kết với bảng users
            $table->unsignedBigInteger('user_id');

            // Thông tin cá nhân
            $table->string('full_name')->nullable();
            $table->string('address')->nullable();
            $table->date('dob')->nullable(); // ngày sinh

            // Thông tin tài chính (tuỳ chọn)
            $table->decimal('monthly_income', 15, 2)->nullable();
            $table->decimal('monthly_spending', 15, 2)->nullable();

            // Dùng cho thuật toán tiết kiệm
            $table->string('saving_style')->default('normal');
            // normal / daily_increase / flexible

            $table->timestamps();

            // foreign key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_infos');
    }
};
