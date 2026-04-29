<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\StudySession;
use App\Models\Subject;
use Illuminate\Database\Seeder;

final class StudySessionSeeder extends Seeder
{
    public function run(): void
    {
        Subject::query()->with('user')->each(function (Subject $subject): void {
            StudySession::factory()->count(5)->create([
                'user_id' => $subject->user_id,
                'subject_id' => $subject->id,
            ]);
        });
    }
}
