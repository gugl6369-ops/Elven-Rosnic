<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('favorite', function (Blueprint $table) {
            $table->dropPrimary(['user_id', 'plant_id']);
        });

        Schema::table('favorite', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_id')->nullable()->constrained('recipe')->cascadeOnDelete();
            $table->unsignedBigInteger('plant_id')->nullable()->change();
            $table->unique(['user_id', 'plant_id']);
            $table->unique(['user_id', 'recipe_id']);
        });

        DB::statement(<<<'SQL'
            alter table favorite add constraint favorite_one_subject check (
                (plant_id is not null and recipe_id is null)
                or (plant_id is null and recipe_id is not null)
            )
        SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('alter table favorite drop constraint if exists favorite_one_subject');

        DB::table('favorite')->whereNull('plant_id')->delete();

        Schema::table('favorite', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'plant_id']);
            $table->dropUnique(['user_id', 'recipe_id']);
            $table->dropConstrainedForeignId('recipe_id');
            $table->dropPrimary(['id']);
            $table->dropColumn('id');
            $table->unsignedBigInteger('plant_id')->nullable(false)->change();
            $table->primary(['user_id', 'plant_id']);
        });
    }
};
