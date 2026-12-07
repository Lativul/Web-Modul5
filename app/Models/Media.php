<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    public const TYPES = ['anime', 'drama', 'manga', 'light_novel'];

    // "media" sudah bentuk jamak, jadi nama tabel ditulis eksplisit
    protected $table = 'media';

    protected $fillable = ['title', 'type', 'genre', 'release_year', 'rating', 'synopsis', 'thumbnail', 'creator_id'];

    protected function casts(): array
    {
        return [
            'release_year' => 'integer',
            'rating' => 'float',
        ];
    }

    // Creator pemilik media (pembuat lewat Creator Studio)
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    // Pengguna yang memasukkan media ini ke koleksinya
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'media_user')
            ->withPivot('status', 'rating')
            ->withTimestamps();
    }

    // ===== Query Scope untuk filter di endpoint index =====
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $keyword ? $query->where('title', 'like', "%{$keyword}%") : $query;
    }

    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return $type ? $query->where('type', $type) : $query;
    }

    public function scopeOfGenre(Builder $query, ?string $genre): Builder
    {
        return $genre ? $query->where('genre', $genre) : $query;
    }
}
