
<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\RfidCardController;
use App\Http\Controllers\FingerprintController;
use App\Http\Controllers\AttendanceMonitoringController;
use App\Http\Controllers\ClassroomAutomationController;
use App\Http\Controllers\ModulePlaceholderController;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [
        LoginController::class,
        'showLoginForm',
    ])->name('login');

    Route::post('/login', [
        LoginController::class,
        'login',
    ])
        ->middleware('throttle:5,1')
        ->name('login.submit');

});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    EnsureUserHasRole::class . ':admin,staff',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [
        DashboardController::class,
        'index',
    ])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Student Management
    |--------------------------------------------------------------------------
    */

    Route::resource('students', StudentController::class);

    /*
    |--------------------------------------------------------------------------
    | Guardian Management
    |--------------------------------------------------------------------------
    */

    Route::resource('guardians', GuardianController::class);

    /*
    |--------------------------------------------------------------------------
    | RFID Management
    |--------------------------------------------------------------------------
    */

    Route::resource('rfid', RfidCardController::class)
        ->parameters([
            'rfid' => 'rfid',
        ]);

    /*
    |--------------------------------------------------------------------------
    | Fingerprint Management
    |--------------------------------------------------------------------------
    */

    Route::resource('fingerprints', FingerprintController::class)
        ->except([
            'show',
        ]);

    /*
    |--------------------------------------------------------------------------
    | Save USB Fingerprint Enrollment
    |--------------------------------------------------------------------------
    |
    | Called after the USB enrollment process reports success.
    | RFID is NOT required for fingerprint registration.
    |
    */

    Route::post('/fingerprints/register-from-device', [
        FingerprintController::class,
        'registerFromDevice',
    ])->name('fingerprints.register-from-device');

    /*
    |--------------------------------------------------------------------------
    | Activate Fingerprint
    |--------------------------------------------------------------------------
    */

    Route::patch('/fingerprints/{fingerprint}/activate', [
        FingerprintController::class,
        'activate',
    ])->name('fingerprints.activate');

    /*
    |--------------------------------------------------------------------------
    | Phase 5 - Attendance Monitoring
    |--------------------------------------------------------------------------
    */

    Route::get('/modules/monitoring', [
        AttendanceMonitoringController::class,
        'index',
    ])->name('monitoring.index');

    Route::get('/modules/monitoring/feed', [
        AttendanceMonitoringController::class,
        'feed',
    ])->name('monitoring.feed');

    /*
    |--------------------------------------------------------------------------
    | Classroom Automation
    |--------------------------------------------------------------------------
    |
    | Displays classroom occupancy and the calculated fan/light power state.
    | The classroom uses one shared automation state.
    |
    */

    Route::get('/modules/classroom-automation', [
        ClassroomAutomationController::class,
        'index',
    ])->name('classroom-automation.index');

    /*
    |--------------------------------------------------------------------------
    | Placeholder Modules
    |--------------------------------------------------------------------------
    |
    | Keep this route after specific module routes.
    |
    */

    Route::get('/modules/{module}', [
        ModulePlaceholderController::class,
        'show',
    ])->name('modules.placeholder');

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [
        LoginController::class,
        'logout',
    ])->name('logout');

});
