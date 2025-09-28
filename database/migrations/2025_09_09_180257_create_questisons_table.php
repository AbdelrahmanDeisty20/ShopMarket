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
        Schema::create('questisons', function (Blueprint $table) {
            $table->id();
            $table->string('questions_ar');
            $table->string('answers_ar');
            $table->string('questions_en');
            $table->string('answers_en');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questisons');
    }
};
