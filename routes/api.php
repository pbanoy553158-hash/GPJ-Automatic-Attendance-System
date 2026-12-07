
<?php

use App\Http\Controllers\Api\DeviceVerificationController;
use App\Http\Controllers\Api\DeviceSessionController;
use App\Http\Middleware\AuthenticateDevice;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ESP32 Device API
|--------------------------------------------------------------------------
|
| These endpoints are used by the ESP32 attendance scanner over Wi-Fi.
|
| Authentication:
| - X-Device-ID
| - Authorization: Bearer DEVICE_TOKEN
|
*/

Route::middleware(AuthenticateDevice::class)
    ->prefix('device')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Attendance Session Status
        |--------------------------------------------------------------------------
        |
        | GET /api/device/session-status
        |
        | Checks whether an administrator has started an attendance session.
        |
        */

        Route::get('/session-status', [
            DeviceSessionController::class,
            'status',
        ])->name('api.device.session-status');

        /*
        |--------------------------------------------------------------------------
        | RFID + Fingerprint Attendance Verification
        |--------------------------------------------------------------------------
        |
        | POST /api/device/verify
        |
        | Verifies that the RFID UID and fingerprint template belong
        | to the same active student before processing attendance.
        |
        */

        Route::post('/verify', [
            DeviceVerificationController::class,
            'verify',
        ])->name('api.device.verify');

    });
