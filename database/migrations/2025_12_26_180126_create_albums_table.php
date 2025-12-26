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
            $table->string('title'); // Название альбома
            $table->string('artist'); // Исполнитель
            $table->string('artist_russian')->nullable(); // Исполнитель на русском
            $table->string('cover_image')->nullable(); // Путь к обложке
            $table->string('duration')->nullable(); // Длительность
            $table->date('release_date')->nullable(); // Дата выпуска
            $table->text('description')->nullable(); // Описание
            $table->string('genre')->nullable(); // Жанр
            $table->softDeletes(); // Для Soft Deletes
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};