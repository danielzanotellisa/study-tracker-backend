<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Goal;
use App\Models\Subject;
use Illuminate\Database\Seeder;

final class GoalSeeder extends Seeder
{
    public function run(): void
    {
        Subject::query()->each(function (Subject $subject): void {
            Goal::factory()->count(2)->create([
                'user_id' => $subject->user_id,
                'subject_id' => $subject->id,
            ]);
        });
    }
}
