<?php

declare(strict_types=1);

namespace App\Providers;

use App\Repositories\AuthRepository;
use App\Repositories\GoalRepository;
use App\Repositories\StudySessionRepository;
use App\Repositories\SubjectRepository;
use App\Services\AuthService;
use App\Services\GoalService;
use App\Services\StatsService;
use App\Services\StudySessionService;
use App\Services\SubjectService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AuthRepository::class);
        $this->app->singleton(SubjectRepository::class);
        $this->app->singleton(StudySessionRepository::class);
        $this->app->singleton(GoalRepository::class);

        $this->app->singleton(AuthService::class);
        $this->app->singleton(SubjectService::class);
        $this->app->singleton(StudySessionService::class);
        $this->app->singleton(GoalService::class);
        $this->app->singleton(StatsService::class);
    }

    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request): array {
            return [
                Limit::perMinute(5)->by($request->ip()),
                Limit::perMinute(5)->by(strtolower((string) $request->input('email'))),
            ];
        });
    }
}
