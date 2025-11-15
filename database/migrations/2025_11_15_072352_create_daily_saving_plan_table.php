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
        Schema::create('daily_saving_plan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('goal_id');
            $table->date('date');
            $table->decimal('suggested_amount', 15, 2);
            $table->decimal('actual_amount', 15, 2)->default(0);
            $table->boolean('is_completed')->default(false);
            $table->timestamps();

            $table->foreign('goal_id')->references('id')->on('saving_goals')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_saving_plan');
    }
};
