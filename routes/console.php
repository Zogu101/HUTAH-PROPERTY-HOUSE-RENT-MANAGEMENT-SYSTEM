<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');



Schedule::command('hutah:calculate-penalties')->dailyAt('08:00');
Schedule::command('hutah:send-reminders')->dailyAt('09:00');
Schedule::command('hutah:check-lease-expiry')->dailyAt('07:00');