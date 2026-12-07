<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // nullable agar data lama (Modul 4, tanpa password) tidak membuat migrasi gagal
            $table->string('password')->nullable()->after('email');
            // role default 'user'; nilai 'creator' hanya lewat seeder, bukan dari register
            $table->string('role')->default('user')->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['password', 'role']);
        });
    }
};
