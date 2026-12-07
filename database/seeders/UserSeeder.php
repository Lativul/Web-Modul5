<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $aditya = User::create(['name' => 'Aditya', 'email' => 'aditya@flipplay.id', 'password' => 'password123']);
        $sari = User::create(['name' => 'Sari', 'email' => 'sari@flipplay.id', 'password' => 'password123']);

        // Isi koleksi awal lewat relasi many-to-many (attach + data pivot)
        $aditya->media()->attach(Media::where('title', 'Moonlit Knight')->value('id'), ['status' => 'completed', 'rating' => 9]);
        $aditya->media()->attach(Media::where('title', 'Aster Bloom')->value('id'), ['status' => 'watching']);
        $sari->media()->attach(Media::where('title', 'Moonlit Knight')->value('id'), ['status' => 'planned']);
    }
}
