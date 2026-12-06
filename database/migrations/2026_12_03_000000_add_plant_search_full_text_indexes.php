<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plant', function (Blueprint $table): void {
            $table->fullText('name', 'plant_name_fulltext')->language('simple');
            $table->fullText('description', 'plant_description_fulltext')->language('simple');
        });
    }

    public function down(): void
    {
        Schema::table('plant', function (Blueprint $table): void {
            $table->dropFullText('plant_name_fulltext');
            $table->dropFullText('plant_description_fulltext');
        });
    }
};
