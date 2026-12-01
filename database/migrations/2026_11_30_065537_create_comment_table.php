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
        Schema::create('comment', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('entity_id');
            $table->foreignId('user_id')->constrained('user')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('comment')->cascadeOnDelete();
            $table->string('entity_type', 32);
            $table->text('content');
            $table->timestampTz('created_at')->useCurrent();
            $table->boolean('is_deleted')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comment');
    }
};
