<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'genre' => $this->genre,
            'release_year' => $this->release_year,
            'rating' => $this->rating,
            'synopsis' => $this->synopsis,

            // File thumbnail: path di disk public + URL publik untuk dibuka di browser
            'thumbnail' => $this->thumbnail,
            'thumbnail_url' => $this->thumbnail ? asset('storage/'.$this->thumbnail) : null,
            'creator_id' => $this->creator_id,

            // Relasi hanya muncul bila sudah di-load (eager loading)
            'users' => UserResource::collection($this->whenLoaded('users')),
            'users_count' => $this->whenCounted('users'),

            // Data pivot muncul saat media diambil lewat koleksi pengguna
            'collection' => $this->whenPivotLoaded('media_user', fn () => [
                'status' => $this->pivot->status,
                'personal_rating' => $this->pivot->rating,
                'added_at' => $this->pivot->created_at,
            ]),
        ];
    }
}
