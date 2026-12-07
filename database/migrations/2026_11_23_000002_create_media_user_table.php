<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pivot table many-to-many: koleksi media milik pengguna
        Schema::create('media_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $table->enum('status', ['planned', 'watching', 'completed'])->default('planned');
            $table->unsignedTinyInteger('rating')->nullable(); // rating pribadi 1-10
            $table->timestamps();

            // Satu media hanya boleh masuk sekali ke koleksi pengguna yang sama
            $table->unique(['user_id', 'media_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_user');
    }
};
