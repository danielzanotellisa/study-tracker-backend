<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\User;
use App\Repositories\GoalRepository;
use App\Repositories\StudySessionRepository;
use App\Repositories\SubjectRepository;
use App\Services\StatsService;
use Mockery;
use Tests\TestCase;

final class StatsServiceTest extends TestCase
{
    public function test_global_stats_aggregates_from_repositories(): void
    {
        $user = new User();
        $user->id = 7;

        $studyRepo = Mockery::mock(StudySessionRepository::class);
        $goalRepo = Mockery::mock(GoalRepository::class);
        $subjectRepo = Mockery::mock(SubjectRepository::class);

        $studyRepo->shouldReceive('totalDurationByUser')->once()->with(7)->andReturn(3600);
        $studyRepo->shouldReceive('countByUser')->once()->with(7)->andReturn(3);
        $subjectRepo->shouldReceive('countByUser')->once()->with(7)->andReturn(2);
        $goalRepo->shouldReceive('countByUser')->once()->with(7)->andReturn(4);
        $goalRepo->shouldReceive('completedCountByUser')->once()->with(7)->andReturn(1);

        $service = new StatsService($studyRepo, $goalRepo, $subjectRepo);

        $stats = $service->global($user);

        $this->assertSame(3, $stats['total_sessions']);
        $this->assertSame(3600, $stats['total_study_time_seconds']);
        $this->assertSame(1.0, $stats['total_study_time_hours']);
        $this->assertSame(2, $stats['subjects_count']);
        $this->assertSame(4, $stats['goals_total']);
        $this->assertSame(1, $stats['goals_completed']);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
