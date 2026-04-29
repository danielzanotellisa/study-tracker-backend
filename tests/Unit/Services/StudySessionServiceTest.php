<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\User;
use App\Repositories\StudySessionRepository;
use App\Repositories\SubjectRepository;
use App\Services\StudySessionService;
use Illuminate\Validation\ValidationException;
use Mockery;
use Tests\TestCase;

final class StudySessionServiceTest extends TestCase
{
    public function test_create_for_user_throws_when_subject_not_owned(): void
    {
        $user = new User();
        $user->id = 1;

        $studyRepo = Mockery::mock(StudySessionRepository::class);
        $subjectRepo = Mockery::mock(SubjectRepository::class);
        $subjectRepo->shouldReceive('findForUser')->once()->with(1, 77)->andReturnNull();

        $service = new StudySessionService($studyRepo, $subjectRepo);

        $this->expectException(ValidationException::class);

        $service->createForUser($user, [
            'subject_id' => 77,
            'started_at' => now()->toISOString(),
            'duration_seconds' => 100,
        ]);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
