<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Configure cron to run `php artisan schedule:run` every minute on the production host.
\Illuminate\Support\Facades\Schedule::command('hrms:expiry-alerts')->dailyAt('07:00')->withoutOverlapping();
