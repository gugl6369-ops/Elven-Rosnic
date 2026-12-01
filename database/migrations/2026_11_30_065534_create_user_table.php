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
        Schema::create('user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pole_id')->nullable()->constrained('pole')->nullOnDelete();
            $table->boolean('is_admin')->default(false);
            $table->string('username', 64)->unique();
            $table->string('avatar', 2048)->nullable();
            $table->string('email', 255)->unique();
            $table->string('password', 255);
            $table->string('name', 255);
            $table->string('status', 32)->nullable();
            $table->string('tiktok', 255)->nullable();
            $table->string('vk', 255)->nullable();
            $table->string('telegram', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
