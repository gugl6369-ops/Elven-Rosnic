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
        Schema::create('plant_pole', function (Blueprint $table) {
            $table->foreignId('plant_id')->constrained('plant')->cascadeOnDelete();
            $table->foreignId('pole_id')->constrained('pole')->cascadeOnDelete();
            $table->decimal('x', 10, 2)->default(0);
            $table->decimal('y', 10, 2)->default(0);
            $table->decimal('size', 10, 2)->default(1);
            $table->decimal('rotate', 7, 2)->default(0);
            $table->primary(['plant_id', 'pole_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plant_pole');
    }
};
