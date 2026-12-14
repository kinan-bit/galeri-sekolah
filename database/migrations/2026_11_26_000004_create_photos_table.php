<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('album_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150)->nullable();
            $table->string('caption', 1000)->nullable();
            $table->string('alt_text', 255)->nullable();
            $table->string('file_path');
            $table->string('thumb_path');
            $table->unsignedInteger('width');
            $table->unsignedInteger('height');
            $table->unsignedInteger('file_size');
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['album_id', 'is_featured']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
