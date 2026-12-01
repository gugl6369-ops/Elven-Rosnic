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
        Schema::create('plant', function (Blueprint $table) {
            $table->id();
            $table->foreignId('genus_id')->constrained('genus')->restrictOnDelete();
            $table->string('name', 255);
            $table->string('image_url', 2048)->nullable();
            $table->decimal('height', 10, 2)->nullable();
            $table->string('description', 500)->nullable();
            $table->string('watering_frequency', 10)->nullable();
            $table->decimal('temp_max', 5, 2)->nullable();
            $table->decimal('temp_min', 5, 2)->nullable();
            $table->string('sunlight', 100)->nullable();
            $table->string('collection', 255)->nullable();
            $table->string('preparation', 255)->nullable();
            $table->string('storage', 255)->nullable();
            $table->string('readiness_check', 255)->nullable();
            $table->string('drying', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plant');
    }
};
