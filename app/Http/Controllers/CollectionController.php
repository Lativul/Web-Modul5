<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCollectionRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Custom action di luar CRUD standar: mengelola koleksi media milik pengguna
 * (attach / detach / sync data pivot pada relasi many-to-many).
 */
class CollectionController extends Controller
{
    // Koleksi bersifat pribadi: hanya pemiliknya yang boleh membaca/mengubah (selain itu 403)
    private function ensureOwner(User $user): void
    {
        abort_unless(auth('api')->id() === $user->id, 403, 'Forbidden');
    }

    // GET /api/users/{user}/collection?status=watching
    public function index(Request $request, User $user)
    {
        $this->ensureOwner($user);

        $query = $user->media();

        // wherePivot hanya ada di relasi BelongsToMany, jadi dipanggil langsung (bukan lewat when())
        if ($status = $request->query('status')) {
            $query->wherePivot('status', $status);
        }

        return MediaResource::collection($query->orderBy('title')->paginate(10)->withQueryString());
    }

    // POST /api/users/{user}/collection   body: {"media_id": 1, "status": "planned"}
    public function store(AddToCollectionRequest $request, User $user): JsonResponse
    {
        $this->ensureOwner($user);

        $mediaId = $request->integer('media_id');

        if ($user->media()->where('media.id', $mediaId)->exists()) {
            return $this->alreadyInCollection();
        }

        try {
            $user->media()->attach($mediaId, [
                'status' => $request->input('status', 'planned'),
                'rating' => $request->input('rating'),
            ]);
        } catch (UniqueConstraintViolationException) {
            // dua request bersamaan: unique index (user_id, media_id) yang menjaga konsistensi
            return $this->alreadyInCollection();
        }

        $media = $user->media()->where('media.id', $mediaId)->first();

        return (new MediaResource($media))
            ->additional(['message' => 'Media berhasil ditambahkan ke koleksi'])
            ->response()
            ->setStatusCode(201);
    }

    // PATCH /api/users/{user}/collection/{media}   body: {"status": "completed", "rating": 9}
    public function update(AddToCollectionRequest $request, User $user, Media $media)
    {
        $this->ensureOwner($user);

        if (! $user->media()->where('media.id', $media->id)->exists()) {
            return $this->notInCollection();
        }

        $user->media()->updateExistingPivot($media->id, $request->only('status', 'rating'));

        return (new MediaResource($user->media()->where('media.id', $media->id)->first()))
            ->additional(['message' => 'Koleksi berhasil diperbarui']);
    }

    // DELETE /api/users/{user}/collection/{media}
    public function destroy(User $user, Media $media): JsonResponse
    {
        $this->ensureOwner($user);

        if ($user->media()->detach($media->id) === 0) {
            return $this->notInCollection();
        }

        return response()->json(['message' => 'Media berhasil dihapus dari koleksi']);
    }

    private function alreadyInCollection(): JsonResponse
    {
        return response()->json(['message' => 'Media sudah ada di koleksi pengguna ini'], 409);
    }

    private function notInCollection(): JsonResponse
    {
        return response()->json(['message' => 'Media tidak ada di koleksi pengguna ini'], 404);
    }
}
