<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\User;
use App\Repositories\SubjectRepository;
use App\Services\SubjectService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Mockery;
use Tests\TestCase;

final class SubjectServiceTest extends TestCase
{
    public function test_list_delegates_to_repository(): void
    {
        $user = new User();
        $user->id = 99;

        $paginator = Mockery::mock(LengthAwarePaginator::class);
        $repo = Mockery::mock(SubjectRepository::class);
        $repo->shouldReceive('paginateByUser')->once()->with(99)->andReturn($paginator);

        $service = new SubjectService($repo);

        $this->assertSame($paginator, $service->list($user));
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
