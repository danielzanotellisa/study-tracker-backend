<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;

final class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->each(function (User $user): void {
            Subject::factory()->count(3)->create([
                'user_id' => $user->id,
            ]);
        });
    }
}
