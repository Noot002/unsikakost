<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kos_id')->constrained('kos')->cascadeOnDelete();
            $table->string('number', 20);
            $table->string('type', 20);
            $table->unsignedInteger('price')->nullable();
            $table->text('facilities')->nullable();
            $table->string('status', 20)->default('tidak_tersedia');
            $table->timestamps();

            $table->unique(['kos_id', 'number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
