<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;

class UserController extends Controller
{
    // GET: Menampilkan pengguna beserta koleksinya
    public function show(User $user)
    {
        $user->load('media');

        return new UserResource($user);
    }

    // GET: Menampilkan koleksi pengguna
    public function collection(User $user)
    {
        $user->load('media');

        return new UserResource($user);
    }

    // POST: Menambahkan media ke koleksi
    public function attach(User $user, Media $media)
    {
        // Periksa apakah media sudah ada
        $alreadyExists = $user->media()
            ->where('media.id', $media->id)
            ->exists();

        if ($alreadyExists) {
            return response()->json([
                'message' => 'Media sudah ada dalam koleksi pengguna.'
            ], 409);
        }

        // Tambahkan relasi
        $user->media()->attach($media->id);

        $user->load('media');

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi.',
            'data' => new UserResource($user)
        ], 201);
    }

    // DELETE: Menghapus media dari koleksi
    public function detach(User $user, Media $media)
    {
        $deleted = $user->media()->detach($media->id);

        if ($deleted === 0) {
            return response()->json([
                'message' => 'Media tidak ditemukan dalam koleksi pengguna.'
            ], 404);
        }

        $user->load('media');

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi.',
            'data' => new UserResource($user)
        ], 200);
    }
}
