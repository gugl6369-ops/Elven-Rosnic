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
        Schema::create('story', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained('user')->cascadeOnDelete();
            $table->string('media_url', 2048);
            $table->string('media_type', 32);
            $table->string('caption', 255)->nullable();
            $table->string('link_url', 2048)->nullable();
            $table->timestampTz('active_from');
            $table->timestampTz('active_until');
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('story');
    }
};
