
<?php

use App\Http\Controllers\Api\DeviceVerificationController;
use App\Http\Middleware\AuthenticateDevice;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ESP32 Device API
|--------------------------------------------------------------------------
|
| These endpoints are for the ESP32 attendance scanner over Wi-Fi.
| USB fingerprint enrollment uses the separate local Python bridge.
|
*/

Route::middleware(AuthenticateDevice::class)
    ->prefix('device')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | RFID + Fingerprint Attendance Verification
        |--------------------------------------------------------------------------
        */

        Route::post('/verify', [
            DeviceVerificationController::class,
            'verify',
        ])->name('api.device.verify');

    });
