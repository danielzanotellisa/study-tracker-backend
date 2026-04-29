<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\StudySession;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithJwt;
use Tests\TestCase;

final class StudySessionApiTest extends TestCase
{
    use InteractsWithJwt;
    use RefreshDatabase;

    public function test_study_session_crud_happy_path(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->create(['user_id' => $user->id]);
        $headers = $this->authHeadersFor($user);

        $create = $this->postJson('/api/study-sessions', [
            'subject_id' => $subject->id,
            'started_at' => now()->toISOString(),
            'duration_seconds' => 3600,
            'notes' => 'Focus block',
        ], $headers)->assertCreated();

        $id = (int) $create->json('data.id');

        $this->getJson('/api/study-sessions', $headers)->assertOk();
        $this->getJson("/api/study-sessions/{$id}", $headers)->assertOk();
        $this->putJson("/api/study-sessions/{$id}", [
            'duration_seconds' => 4200,
        ], $headers)
            ->assertOk()
            ->assertJsonPath('data.duration_seconds', 4200);

        $this->deleteJson("/api/study-sessions/{$id}", [], $headers)->assertNoContent();
    }

    public function test_study_session_rejects_other_users_subject(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $subject = Subject::factory()->create(['user_id' => $owner->id]);

        $headers = $this->authHeadersFor($intruder);

        $this->postJson('/api/study-sessions', [
            'subject_id' => $subject->id,
            'started_at' => now()->toISOString(),
            'duration_seconds' => 3600,
        ], $headers)->assertUnprocessable();
    }

    public function test_study_session_scope_blocks_other_user_access(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $subject = Subject::factory()->create(['user_id' => $owner->id]);
        $session = StudySession::factory()->create([
            'user_id' => $owner->id,
            'subject_id' => $subject->id,
        ]);

        $headers = $this->authHeadersFor($other);

        $this->getJson("/api/study-sessions/{$session->id}", $headers)->assertNotFound();
    }
}
