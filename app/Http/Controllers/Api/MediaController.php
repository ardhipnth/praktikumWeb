<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    // GET: Menampilkan seluruh media
    public function index(Request $request)
    {
        $query = Media::with('users');

        if ($request->filled('search')) {
            $query->where(
                'title',
                'like',
                '%' . $request->search . '%'
            );
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $media = $query->latest()->paginate(10);

        return MediaResource::collection($media);
    }

    // GET: Detail media
    public function show(Media $media)
    {
        $media->load('users');

        return new MediaResource($media);
    }

    // POST: Menambahkan media beserta thumbnail
    public function store(StoreMediaRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('file_path')) {
            $data['file_path'] = $request->file('file_path')
                ->store('media', 'public');
        }

        $media = Media::create($data);

        $media->load('users');

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    // PATCH: Mengubah media
    public function update(
        UpdateMediaRequest $request,
        Media $media
    ) {
        $data = $request->validated();

        if ($request->hasFile('file_path')) {

            // Hapus thumbnail lama jika ada
            if (
                $media->file_path &&
                Storage::disk('public')->exists($media->file_path)
            ) {
                Storage::disk('public')->delete($media->file_path);
            }

            // Simpan thumbnail baru
            $data['file_path'] = $request->file('file_path')
                ->store('media', 'public');
        }

        $media->update($data);

        $media->load('users');

        return new MediaResource($media);
    }

    // DELETE: Menghapus media
    public function destroy(Media $media)
    {
        // Hapus thumbnail jika tersedia
        if (
            $media->file_path &&
            Storage::disk('public')->exists($media->file_path)
        ) {
            Storage::disk('public')->delete($media->file_path);
        }

        $media->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus.'
        ], 200);
    }
}
