<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Scheduler otomatis untuk pengingat deadline MKWK
Schedule::command('mkwk:send-deadline-reminders')->dailyAt('08:00');