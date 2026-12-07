<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Entitas Media: anime, drama, manga, light novel (lanjutan Modul 3)
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->enum('type', ['anime', 'drama', 'manga', 'light_novel']);
            $table->string('genre');
            $table->unsignedSmallInteger('release_year');
            $table->decimal('rating', 3, 1)->default(0);
            $table->text('synopsis')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
