<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;

class UserController extends Controller
{
    // GET /api/users
    public function index()
    {
        return UserResource::collection(User::withCount('media')->paginate(10));
    }

    // GET /api/users/{user}  -> beserta koleksi medianya (eager loading)
    public function show(User $user)
    {
        return new UserResource($user->load('media')->loadCount('media'));
    }
}
