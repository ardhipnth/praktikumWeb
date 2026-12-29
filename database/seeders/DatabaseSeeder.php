<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'FlipPlay User',
                'password' => 'password',
            ]
        );

        $this->call([
            CreatorSeeder::class,
            MediaSeeder::class,
        ]);
    }
}
