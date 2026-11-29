<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Device;
use App\Services\ClassroomAutomationService;
use Illuminate\Contracts\View\View;

class ClassroomAutomationController extends Controller
{
    /**
     * Display the classroom automation dashboard.
     */
    public function index(
        ClassroomAutomationService $automationService
    ): View {

        /*
        |--------------------------------------------------------------------------
        | Current Philippine Date and Time
        |--------------------------------------------------------------------------
        */

        $now = now(config('app.timezone', 'Asia/Manila'));

        /*
        |--------------------------------------------------------------------------
        | Classroom Occupancy and Automation Status
        |--------------------------------------------------------------------------
        */

        $automation = $automationService->getStatus($now);

        /*
        |--------------------------------------------------------------------------
        | Students Currently Inside the Classroom
        |--------------------------------------------------------------------------
        |
        | All schedules are included because the system has only
        | one shared classroom, fan, and lighting system.
        |
        */

        $studentsInside = Attendance::query()
            ->with([
                'student',
                'schedule',
            ])
            ->whereDate(
                'attendance_date',
                $now->toDateString()
            )
            ->whereNotNull('time_in')
            ->whereNull('time_out')
            ->orderBy('time_in')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Latest Attendance Activity
        |--------------------------------------------------------------------------
        */

        $latestAttendance = Attendance::query()
            ->with([
                'student',
                'schedule',
            ])
            ->whereDate(
                'attendance_date',
                $now->toDateString()
            )
            ->where(function ($query) {
                $query->whereNotNull('time_in')
                    ->orWhereNotNull('time_out');
            })
            ->latest('updated_at')
            ->first();

        /*
        |--------------------------------------------------------------------------
        | ESP32 Device
        |--------------------------------------------------------------------------
        |
        | Heartbeat within the last two minutes means the device
        | is considered connected.
        |
        */

        $device = Device::query()
            ->where('is_active', true)
            ->orderByDesc('last_heartbeat_at')
            ->first();

        $deviceConnected = $device
            && $device->last_heartbeat_at
            && $device->last_heartbeat_at->greaterThanOrEqualTo(
                $now->copy()->subMinutes(2)
            );

        /*
        |--------------------------------------------------------------------------
        | Dashboard View
        |--------------------------------------------------------------------------
        */

        return view('classroom-automation.index', [
            'automation' => $automation,
            'studentsInside' => $studentsInside,
            'latestAttendance' => $latestAttendance,
            'device' => $device,
            'deviceConnected' => (bool) $deviceConnected,
            'currentTime' => $now,
        ]);
    }
}
