<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\StudySession;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudySession>
 */
final class StudySessionFactory extends Factory
{
    protected $model = StudySession::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'subject_id' => Subject::factory(),
            'started_at' => fake()->dateTimeBetween('-30 days', 'now'),
            'duration_seconds' => fake()->numberBetween(600, 7200),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
