<?php

namespace App\Http\Controllers\Creator;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Creator Studio: CRUD konten, hanya untuk role creator (middleware 'role:creator' di routes/api.php).
 * Creator hanya bisa mengelola media miliknya sendiri (kolom creator_id).
 */
class MediaController extends Controller
{
    // Media milik creator lain (atau tanpa pemilik) tidak boleh disentuh -> 403
    private function ensureOwner(Media $media): void
    {
        abort_unless($media->creator_id === auth('api')->id(), 403, 'Forbidden');
    }

    // GET /api/creator/media  -> daftar media milik creator yang login
    public function index(Request $request)
    {
        $media = auth('api')->user()->createdMedia()
            ->search($request->query('search'))
            ->ofType($request->query('type'))
            ->withCount('users')
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return MediaResource::collection($media);
    }

    // GET /api/creator/media/{media}
    public function show(Media $media)
    {
        $this->ensureOwner($media);

        return new MediaResource($media->loadCount('users'));
    }

    // POST /api/creator/media  (multipart/form-data bila ada thumbnail)
    public function store(StoreMediaRequest $request): JsonResponse
    {
        $data = $request->validated();
        unset($data['thumbnail']); // objek file tidak boleh masuk kolom; yang disimpan hanya path-nya

        if ($request->hasFile('thumbnail')) {
            // simpan di storage/app/public/thumbnails dengan nama acak (aman dari nama file berbahaya)
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $data['creator_id'] = auth('api')->id(); // pemilik ditentukan server, bukan client

        $media = Media::create($data);

        return (new MediaResource($media->refresh()))->response()->setStatusCode(201);
    }

    // PATCH /api/creator/media/{media}
    // Catatan: PHP tidak membaca multipart pada PATCH, jadi kirim thumbnail lewat POST + field _method=PATCH
    public function update(StoreMediaRequest $request, Media $media)
    {
        $this->ensureOwner($media);

        $data = $request->validated();
        unset($data['thumbnail']);

        if ($request->hasFile('thumbnail')) {
            if ($media->thumbnail) {
                Storage::disk('public')->delete($media->thumbnail); // hapus file lama
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media->update($data);

        return new MediaResource($media->refresh());
    }

    // DELETE /api/creator/media/{media}
    public function destroy(Media $media): JsonResponse
    {
        $this->ensureOwner($media);

        if ($media->thumbnail) {
            Storage::disk('public')->delete($media->thumbnail);
        }

        $media->delete();

        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}
