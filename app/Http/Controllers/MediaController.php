<?php

namespace App\Http\Controllers;

use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;

// Katalog publik (tanpa login): hanya membaca. Menulis data ada di Creator Studio.
class MediaController extends Controller
{
    // GET /api/media?search=moon&type=anime&genre=Action
    public function index(Request $request)
    {
        $media = Media::query()
            ->search($request->query('search'))
            ->ofType($request->query('type'))
            ->ofGenre($request->query('genre'))
            ->withCount('users')
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return MediaResource::collection($media);
    }

    // GET /api/media/{media}  -> detail beserta pengguna yang memasukkannya ke koleksi
    public function show(Media $media)
    {
        return new MediaResource($media->load('users')->loadCount('users'));
    }
}
