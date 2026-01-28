<?php

use App\Jobs\SendWahaBroadcast;
use Illuminate\Foundation\Inspiring;
use App\Jobs\GenerateMonthlyBroadcast;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');



Schedule::job(new GenerateMonthlyBroadcast)
    ->dailyAt('01:00')
    ->withoutOverlapping()
    ->onOneServer();

// Schedule::job(new GenerateMonthlyBroadcast()) // Test Schedule
//     ->everyMinute()
//     ->withoutOverlapping();


Schedule::job(new SendWahaBroadcast())
    ->everyMinute()
    ->withoutOverlapping();
