<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();



// Schedule::command('recommend:weekly-scents')->weeklyOn(1, '02:00'); // every Monday at 2AM


Schedule::command('recommend:weekly-scents')->everyMinute();
