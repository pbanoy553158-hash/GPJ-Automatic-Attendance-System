
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Artisan Commands
|--------------------------------------------------------------------------
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Automatic Attendance Time-Out and Session Ending
|--------------------------------------------------------------------------
|
| Automatically ends active attendance sessions and records Time Out for
| students with a Time In when the configured class end time is reached.
|
*/

Schedule::command('attendance:auto-end-sessions')
    ->everyMinute()
    ->timezone('Asia/Manila')
    ->withoutOverlapping();
