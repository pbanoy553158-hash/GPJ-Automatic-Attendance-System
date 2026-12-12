
<?php

use App\Http\Controllers\AttendanceMonitoringController;
use App\Http\Controllers\AttendanceSessionController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ClassroomAutomationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\FingerprintController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\ModulePlaceholderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RfidCardController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SmsNotificationController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SystemSettingsController;
use App\Http\Controllers\UserManagementController;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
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
    EnsureUserHasRole::class.':admin,staff',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Student Management
    |--------------------------------------------------------------------------
    */

    // Restore must be declared before the resource routes.
    Route::patch('/students/{id}/restore', [
        StudentController::class,
        'restore',
    ])->name('students.restore');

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

    // Reactivate an inactive RFID card.
    Route::patch('/rfid/{rfid}/activate', [
        RfidCardController::class,
        'activate',
    ])->name('rfid.activate');

    Route::resource('rfid', RfidCardController::class)
        ->parameters([
            'rfid' => 'rfid',
        ]);

    /*
    |--------------------------------------------------------------------------
    | Fingerprint Management
    |--------------------------------------------------------------------------
    */

    // Automatically save fingerprint enrollment from the ESP32.
    Route::post('/fingerprints/register-from-device', [
        FingerprintController::class,
        'registerFromDevice',
    ])->name('fingerprints.register-from-device');

    // Reactivate an inactive fingerprint mapping.
    Route::patch('/fingerprints/{fingerprint}/activate', [
        FingerprintController::class,
        'activate',
    ])->name('fingerprints.activate');

    Route::resource('fingerprints', FingerprintController::class)
        ->except([
            'show',
        ]);

    /*
    |--------------------------------------------------------------------------
    | Credential Authorization - Admin Only
    |--------------------------------------------------------------------------
    */

    Route::middleware([
        EnsureUserHasRole::class.':admin',
    ])->group(function () {

        Route::post('/rfid/{rfid}/authorize-edit', [
            RfidCardController::class,
            'authorizeEdit',
        ])->name('rfid.authorize-edit');

        Route::post('/fingerprints/{fingerprint}/authorize-edit', [
            FingerprintController::class,
            'authorizeEdit',
        ])->name('fingerprints.authorize-edit');

    });

    /*
    |--------------------------------------------------------------------------
    | Schedule Management - Admin Only
    |--------------------------------------------------------------------------
    */

    Route::middleware([
        EnsureUserHasRole::class.':admin',
    ])->prefix('schedules')->name('schedules.')->group(function () {

        Route::get('/', [ScheduleController::class, 'index'])
            ->name('index');

        Route::get('/create', [ScheduleController::class, 'create'])
            ->name('create');

        Route::post('/', [ScheduleController::class, 'store'])
            ->name('store');

        Route::get('/{schedule}/edit', [ScheduleController::class, 'edit'])
            ->name('edit');

        Route::put('/{schedule}', [ScheduleController::class, 'update'])
            ->name('update');

        Route::patch('/{schedule}/activate', [
            ScheduleController::class,
            'activate',
        ])->name('activate');

        Route::patch('/{schedule}/deactivate', [
            ScheduleController::class,
            'deactivate',
        ])->name('deactivate');

        Route::delete('/{schedule}', [
            ScheduleController::class,
            'destroy',
        ])->name('destroy');

    });

    /*
    |--------------------------------------------------------------------------
    | Audit Logs - Admin Only
    |--------------------------------------------------------------------------
    */

    Route::middleware([
        EnsureUserHasRole::class.':admin',
    ])->prefix('admin/audit-logs')->name('audit-logs.')->group(function () {

        Route::get('/', [AuditLogController::class, 'index'])
            ->name('index');

    });

    /*
    |--------------------------------------------------------------------------
    | Administration - Admin Only
    |--------------------------------------------------------------------------
    */

    Route::middleware([
        EnsureUserHasRole::class.':admin',
    ])->prefix('admin')->name('admin.')->group(function () {

        Route::resource('devices', DeviceController::class)
            ->except([
                'show',
                'destroy',
            ]);

        Route::patch('/devices/{device}/toggle-active', [
            DeviceController::class,
            'toggleActive',
        ])->name('devices.toggle-active');

        Route::patch('/devices/{device}/rotate-token', [
            DeviceController::class,
            'rotateToken',
        ])->name('devices.rotate-token');

        Route::resource('users', UserManagementController::class)
            ->except([
                'show',
                'destroy',
            ]);

        Route::patch('/users/{user}/toggle-active', [
            UserManagementController::class,
            'toggleActive',
        ])->name('users.toggle-active');

        Route::get('/settings', [
            SystemSettingsController::class,
            'index',
        ])->name('settings.index');

        Route::put('/settings', [
            SystemSettingsController::class,
            'update',
        ])->name('settings.update');

    });

    /*
    |--------------------------------------------------------------------------
    | Attendance Session Management
    |--------------------------------------------------------------------------
    */

    Route::post('/attendance-sessions/start', [
        AttendanceSessionController::class,
        'start',
    ])->name('attendance-sessions.start');

    Route::post('/attendance-sessions/{attendanceSession}/end', [
        AttendanceSessionController::class,
        'end',
    ])->name('attendance-sessions.end');

    /*
    |--------------------------------------------------------------------------
    | Attendance Monitoring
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
    | Past Attendance Sessions
    |--------------------------------------------------------------------------
    */

    Route::get('/modules/monitoring/past', [
        AttendanceMonitoringController::class,
        'past',
    ])->name('monitoring.past');

    Route::get('/modules/monitoring/past/{session}', [
        AttendanceMonitoringController::class,
        'pastShow',
    ])->name('monitoring.past.show');

    /*
    |--------------------------------------------------------------------------
    | Classroom Automation
    |--------------------------------------------------------------------------
    */

    Route::get('/modules/classroom-automation', [
        ClassroomAutomationController::class,
        'index',
    ])->name('classroom-automation.index');

    /*
    |--------------------------------------------------------------------------
    | Reports and Analytics
    |--------------------------------------------------------------------------
    */

    Route::get('/modules/reports', [
        ReportController::class,
        'index',
    ])->name('reports.index');

    // Export the filtered attendance report as CSV.
    Route::get('/modules/reports/export', [
        ReportController::class,
        'exportCsv',
    ])->name('reports.export');

    /*
    |--------------------------------------------------------------------------
    | SMS Notifications
    |--------------------------------------------------------------------------
    */

    Route::get('/modules/sms', [
        SmsNotificationController::class,
        'index',
    ])->name('sms.index');

    /*
    |--------------------------------------------------------------------------
    | Placeholder Modules
    |--------------------------------------------------------------------------
    |
    | Keep this route after all specifically defined module routes.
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

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

});
