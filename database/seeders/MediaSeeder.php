<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title' => 'Beyond the Blue Horizon', 'creator' => 'A. Hikari', 'genre' => 'Adventure · Fantasy', 'release_year' => 2024, 'type' => 'anime'],
            ['title' => 'The Last Paper Crane', 'creator' => 'Mika Sato', 'genre' => 'Slice of Life', 'release_year' => 2023, 'type' => 'manga'],
            ['title' => 'A Thousand Quiet Moons', 'creator' => 'Nara Wijaya', 'genre' => 'Romance · Drama', 'release_year' => 2025, 'type' => 'novel'],
            ['title' => 'Midnight in Kyoto', 'creator' => 'Studio Aster', 'genre' => 'Mystery · Romance', 'release_year' => 2024, 'type' => 'drama'],
            ['title' => 'Echoes of Tomorrow', 'creator' => 'Ren Takahashi', 'genre' => 'Sci-Fi · Action', 'release_year' => 2022, 'type' => 'anime'],
            ['title' => 'Letters from Winter', 'creator' => 'Ayu Prameswari', 'genre' => 'Coming of Age', 'release_year' => 2025, 'type' => 'novel'],
        ];

        foreach ($items as $item) {
            Media::updateOrCreate(['title' => $item['title']], $item);
        }
    }
}
