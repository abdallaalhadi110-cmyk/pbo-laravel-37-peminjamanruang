<?php

namespace App\Providers;

use App\Interfaces\ConflictCheckerInterface;
use App\Interfaces\PermitGeneratorInterface;
use App\Services\Permit\PermitLetterGenerator;
use App\Services\Scheduling\ScheduleConflictChecker;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ConflictCheckerInterface::class, function () {
            return new ScheduleConflictChecker();
        });

        $this->app->bind(PermitGeneratorInterface::class, PermitLetterGenerator::class);
    }

    public function boot(): void
    {
        //
    }
}
