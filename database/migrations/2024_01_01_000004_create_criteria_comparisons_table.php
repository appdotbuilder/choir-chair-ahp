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
        Schema::create('criteria_comparisons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('criterion_a_id');
            $table->unsignedBigInteger('criterion_b_id');
            $table->decimal('comparison_value', 8, 4)->comment('AHP scale value (1-9)');
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('criterion_a_id')->references('id')->on('criteria')->onDelete('cascade');
            $table->foreign('criterion_b_id')->references('id')->on('criteria')->onDelete('cascade');
            
            $table->unique(['user_id', 'criterion_a_id', 'criterion_b_id'], 'unique_criteria_comparison');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('criteria_comparisons');
    }
};