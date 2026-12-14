<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photo_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('photo_id')->constrained()->cascadeOnDelete();
            $table->string('ip_address', 45);
            $table->timestamps();

            // Satu pengunjung (berdasarkan IP) hanya bisa memberi satu like per foto.
            $table->unique(['photo_id', 'ip_address']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photo_likes');
    }
};
