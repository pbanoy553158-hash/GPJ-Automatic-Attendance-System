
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
| Automatic Attendance Session Ending
|--------------------------------------------------------------------------
|
| Automatically ends active attendance sessions when the class schedule's
| configured time_out_time is reached.
|
*/

Schedule::command('attendance:auto-end-sessions')
    ->everyMinute()
    ->timezone('Asia/Manila')
    ->withoutOverlapping();
