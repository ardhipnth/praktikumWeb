<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'title',
        'creator',
        'genre',
        'release_year',
        'type',
        'file_path',
    ];

    protected function casts(): array
    {
        return [
            'release_year' => 'integer',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'media_user',
            'media_id',
            'user_id'
        );
    }
}
