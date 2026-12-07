<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: Creator -> Media (butuh creator_id) -> User (koleksi merujuk ke media)
        $this->call([
            CreatorSeeder::class,
            MediaSeeder::class,
            UserSeeder::class,
        ]);
    }
}
