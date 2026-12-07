<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

// Modul 5: User sekarang bisa login (Authenticatable) dan menjadi subjek token JWT.
class User extends Authenticatable implements JWTSubject
{
    use HasFactory;

    // 'role' SENGAJA tidak ada di $fillable: role tidak boleh diisi dari request (mass assignment).
    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        // 'hashed': password otomatis di-hash saat disimpan, tidak perlu Hash::make() manual
        return ['password' => 'hashed'];
    }

    // ===== JWTSubject =====
    // Isi klaim "sub" pada token: id pengguna
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // Klaim tambahan pada token (tidak dipakai)
    public function getJWTCustomClaims(): array
    {
        return [];
    }

    // Koleksi media milik pengguna (many-to-many lewat tabel pivot media_user)
    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'media_user')
            ->withPivot('status', 'rating')
            ->withTimestamps();
    }

    // Media yang dibuat creator ini lewat Creator Studio
    public function createdMedia(): HasMany
    {
        return $this->hasMany(Media::class, 'creator_id');
    }
}
