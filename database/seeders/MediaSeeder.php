<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    // Data awal sama dengan prototype FlipPlay di Modul 3
    public function run(): void
    {
        // Semua media awal dimiliki akun creator hasil CreatorSeeder
        $creatorId = User::where('role', 'creator')->value('id');

        $items = [
            ['Moonlit Knight', 'anime', 'Action', 2024, 8.7, 'Ksatria bulan melawan kegelapan.'],
            ['Echoes of Time', 'drama', 'Mystery', 2023, 8.1, 'Misteri yang terhubung lintas waktu.'],
            ['Aster Bloom', 'manga', 'Romance', 2022, 9.0, 'Kisah cinta di taman bunga aster.'],
            ['Lantern Archive', 'light_novel', 'Fantasy', 2021, 7.8, 'Arsip rahasia yang diterangi lentera.'],
            ['Tidebreaker', 'anime', 'Adventure', 2020, 8.4, 'Petualangan menembus badai laut.'],
            ['Rain on Paper', 'drama', 'Drama', 2019, 7.2, 'Surat-surat yang basah oleh hujan.'],
        ];

        foreach ($items as [$title, $type, $genre, $year, $rating, $synopsis]) {
            Media::create([
                'title' => $title,
                'type' => $type,
                'genre' => $genre,
                'release_year' => $year,
                'rating' => $rating,
                'synopsis' => $synopsis,
                'creator_id' => $creatorId,
            ]);
        }
    }
}
