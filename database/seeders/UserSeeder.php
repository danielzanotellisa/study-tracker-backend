<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

final class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'Study User',
                'password' => Hash::make('password123A'),
            ]
        );

        User::factory()->count(3)->create();
    }
}
