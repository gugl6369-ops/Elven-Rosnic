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
        Schema::create('recipe_plant', function (Blueprint $table) {
            $table->foreignId('recipe_id')->constrained('recipe')->cascadeOnDelete();
            $table->foreignId('plant_id')->constrained('plant')->cascadeOnDelete();
            $table->primary(['recipe_id', 'plant_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipe_plant');
    }
};
