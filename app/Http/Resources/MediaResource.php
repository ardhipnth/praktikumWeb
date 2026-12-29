<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Filesystem\FilesystemAdapter;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Membuat URL file jika media memiliki file_path
        $fileUrl = null;

        if ($this->file_path) {
            /** @var FilesystemAdapter $disk */
            $disk = Storage::disk('public');

            $fileUrl = $disk->url($this->file_path);
        }

        return [
            'id' => $this->id,
            'title' => $this->title,
            'creator' => $this->creator,
            'genre' => $this->genre,
            'release_year' => $this->release_year,
            'type' => $this->type,

            'file_path' => $this->file_path,
            'file_url' => $fileUrl,

            'users' => UserResource::collection(
                $this->whenLoaded('users')
            ),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
