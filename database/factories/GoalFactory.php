<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Goal;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Goal>
 */
final class GoalFactory extends Factory
{
    protected $model = Goal::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $target = fake()->numberBetween(10, 100);
        $current = fake()->numberBetween(0, $target);

        return [
            'user_id' => User::factory(),
            'subject_id' => Subject::factory(),
            'title' => fake()->sentence(4),
            'target_value' => $target,
            'current_value' => $current,
            'target_date' => fake()->optional()->dateTimeBetween('now', '+90 days'),
            'completed_at' => $current >= $target ? now() : null,
        ];
    }
}
