<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Goal;
use App\Models\StudySession;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithJwt;
use Tests\TestCase;

final class StatsApiTest extends TestCase
{
    use InteractsWithJwt;
    use RefreshDatabase;

    public function test_stats_endpoints_return_computed_data(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->create(['user_id' => $user->id]);

        StudySession::factory()->count(2)->create([
            'user_id' => $user->id,
            'subject_id' => $subject->id,
            'duration_seconds' => 1800,
        ]);

        Goal::factory()->create([
            'user_id' => $user->id,
            'subject_id' => $subject->id,
            'target_value' => 10,
            'current_value' => 10,
            'completed_at' => now(),
        ]);

        $headers = $this->authHeadersFor($user);

        $this->getJson('/api/stats', $headers)
            ->assertOk()
            ->assertJsonPath('data.total_sessions', 2)
            ->assertJsonPath('data.goals_completed', 1);

        $this->getJson('/api/stats/subject/'.$subject->id, $headers)
            ->assertOk()
            ->assertJsonPath('data.total_sessions', 2);
    }

    public function test_subject_stats_rejects_foreign_subject(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $subject = Subject::factory()->create(['user_id' => $owner->id]);

        $headers = $this->authHeadersFor($other);

        $this->getJson('/api/stats/subject/'.$subject->id, $headers)->assertNotFound();
    }
}
