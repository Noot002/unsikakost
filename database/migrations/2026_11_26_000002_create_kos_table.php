<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('category', 10);
            $table->string('village', 60);
            $table->string('address', 255);
            $table->string('contact_masked', 30)->nullable();
            $table->text('description')->nullable();
            $table->string('image_url', 2048)->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['village', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kos');
    }
};
