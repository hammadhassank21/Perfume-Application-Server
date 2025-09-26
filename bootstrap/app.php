<?php

use App\Http\Middleware\LanguageManager;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )


    ->withSchedule(function (\Illuminate\Console\Scheduling\Schedule $schedule) {
        // Add your scheduled commands here
        $schedule->command('meditations:generate-weekly')
            ->weeklyOn(1, '03:00'); // Every Monday at 3 AM
    })








    ->withMiddleware(function (Middleware $middleware) {})
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
