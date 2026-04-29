<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithJwt;
use Tests\TestCase;

final class SubjectApiTest extends TestCase
{
    use InteractsWithJwt;
    use RefreshDatabase;

    public function test_subject_crud_happy_path(): void
    {
        $headers = $this->authHeadersFor();

        $create = $this->postJson('/api/subjects', [
            'name' => 'Mathematics',
            'color' => '#00ff00',
            'description' => 'Algebra and geometry',
        ], $headers)->assertCreated();

        $id = (int) $create->json('data.id');

        $this->getJson('/api/subjects', $headers)->assertOk();
        $this->getJson("/api/subjects/{$id}", $headers)->assertOk();

        $this->putJson("/api/subjects/{$id}", [
            'name' => 'Advanced Mathematics',
        ], $headers)
            ->assertOk()
            ->assertJsonPath('data.name', 'Advanced Mathematics');

        $this->deleteJson("/api/subjects/{$id}", [], $headers)->assertNoContent();
    }

    public function test_subject_scope_blocks_other_user_access(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $subject = Subject::factory()->create(['user_id' => $owner->id]);

        $headers = $this->authHeadersFor($other);

        $this->getJson("/api/subjects/{$subject->id}", $headers)->assertNotFound();
        $this->putJson("/api/subjects/{$subject->id}", ['name' => 'Hack'], $headers)->assertNotFound();
        $this->deleteJson("/api/subjects/{$subject->id}", [], $headers)->assertNotFound();
    }

    public function test_subject_routes_require_authentication(): void
    {
        $this->getJson('/api/subjects')->assertUnauthorized();
    }
}
