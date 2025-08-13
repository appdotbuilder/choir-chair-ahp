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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('criterion_id');
            $table->unsignedBigInteger('candidate_a_id');
            $table->unsignedBigInteger('candidate_b_id');
            $table->decimal('comparison_value', 8, 4)->comment('AHP scale value (1-9)');
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('criterion_id')->references('id')->on('criteria')->onDelete('cascade');
            $table->foreign('candidate_a_id')->references('id')->on('candidates')->onDelete('cascade');
            $table->foreign('candidate_b_id')->references('id')->on('candidates')->onDelete('cascade');
            
            $table->unique(['user_id', 'criterion_id', 'candidate_a_id', 'candidate_b_id'], 'unique_evaluation');
            $table->index(['criterion_id', 'candidate_a_id', 'candidate_b_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};