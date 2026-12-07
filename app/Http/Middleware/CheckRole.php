<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Membatasi akses berdasarkan role. Pemakaian di route: ->middleware('role:creator')
// Harus dijalankan SETELAH auth:api, supaya pengguna sudah dikenali.
class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = auth('api')->user();

        // Tidak punya role yang diizinkan -> 403 Forbidden (beda dengan 401 = belum login)
        if (! $user || ! in_array($user->role, $roles, true)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $next($request);
    }
}
