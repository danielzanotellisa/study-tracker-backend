<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\User;
use App\Repositories\GoalRepository;
use App\Repositories\SubjectRepository;
use App\Services\GoalService;
use Illuminate\Validation\ValidationException;
use Mockery;
use Tests\TestCase;

final class GoalServiceTest extends TestCase
{
    public function test_create_for_user_throws_when_subject_not_owned(): void
    {
        $user = new User();
        $user->id = 1;

        $goalRepo = Mockery::mock(GoalRepository::class);
        $subjectRepo = Mockery::mock(SubjectRepository::class);
        $subjectRepo->shouldReceive('findForUser')->once()->with(1, 50)->andReturnNull();

        $service = new GoalService($goalRepo, $subjectRepo);

        $this->expectException(ValidationException::class);

        $service->createForUser($user, [
            'subject_id' => 50,
            'title' => 'Goal',
            'target_value' => 5,
            'current_value' => 0,
        ]);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
