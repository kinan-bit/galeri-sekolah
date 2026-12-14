<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('albums', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 150);
            $table->string('slug', 180)->unique();
            $table->text('description')->nullable();
            $table->date('event_date');
            // Diisi setelah foto pertama diunggah; relasi dijaga di level aplikasi.
            $table->unsignedBigInteger('cover_photo_id')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['event_date', 'is_featured']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
