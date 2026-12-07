<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            // path file thumbnail pada disk public (mis. thumbnails/abc.jpg)
            $table->string('thumbnail')->nullable()->after('synopsis');
            // creator pemilik media; jika akun creator dihapus, kolom ini jadi NULL
            $table->foreignId('creator_id')->nullable()->after('thumbnail')
                ->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropConstrainedForeignId('creator_id');
            $table->dropColumn('thumbnail');
        });
    }
};
