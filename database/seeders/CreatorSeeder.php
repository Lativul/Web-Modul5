<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// Akun creator dibuat di sini (bukan lewat register). forceFill dipakai karena 'role' tidak ada di $fillable.
class CreatorSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrNew(['email' => 'creator@flipplay.id'])
            ->forceFill([
                'name' => 'Creator FlipPlay',
                'password' => 'creator12345', // di-hash otomatis oleh cast 'hashed'
                'role' => 'creator',
            ])
            ->save();
    }
}
