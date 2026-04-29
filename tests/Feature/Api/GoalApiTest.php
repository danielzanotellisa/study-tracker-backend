<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Goal;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithJwt;
use Tests\TestCase;

final class GoalApiTest extends TestCase
{
    use InteractsWithJwt;
    use RefreshDatabase;

    public function test_goal_crud_and_auto_complete(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->create(['user_id' => $user->id]);
        $headers = $this->authHeadersFor($user);

        $create = $this->postJson('/api/goals', [
            'subject_id' => $subject->id,
            'title' => 'Study 20h',
            'target_value' => 20,
            'current_value' => 5,
        ], $headers)->assertCreated();

        $id = (int) $create->json('data.id');

        $update = $this->putJson("/api/goals/{$id}", [
            'current_value' => 20,
        ], $headers)->assertOk();

        $this->assertNotNull($update->json('data.completed_at'));

        $this->deleteJson("/api/goals/{$id}", [], $headers)->assertNoContent();
    }

    public function test_goal_scope_blocks_other_user_access(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $subject = Subject::factory()->create(['user_id' => $owner->id]);
        $goal = Goal::factory()->create([
            'user_id' => $owner->id,
            'subject_id' => $subject->id,
        ]);

        $headers = $this->authHeadersFor($other);

        $this->getJson("/api/goals/{$goal->id}", $headers)->assertNotFound();
    }
}
