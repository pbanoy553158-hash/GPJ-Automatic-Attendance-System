<?php

namespace App\Services;

use App\Models\Attendance;
use Illuminate\Support\Carbon;

class ClassroomAutomationService
{
    /**
     * Calculate the shared classroom power target.
     *
     * All schedules share one classroom, one fan system,
     * and one lighting system.
     */
    public function getStatus(?Carbon $date = null): array
    {
        $date = ($date ?? now(
            config('app.timezone', 'Asia/Manila')
        ))->copy();

        /*
        |--------------------------------------------------------------------------
        | Count Students Currently Inside
        |--------------------------------------------------------------------------
        */

        $studentsInside = Attendance::query()
            ->whereDate(
                'attendance_date',
                $date->toDateString()
            )
            ->whereNotNull('time_in')
            ->whereNull('time_out')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Calculate Shared Power Target
        |--------------------------------------------------------------------------
        */

        $shouldBeOn = $studentsInside > 0;

        return [
            'power_state' => $shouldBeOn ? 'on' : 'off',

            'students_inside' => $studentsInside,

            'should_power_on' => $shouldBeOn,

            'reason' => $shouldBeOn
                ? 'Students are still recorded inside the classroom.'
                : 'No students are currently recorded inside the classroom.',

            'checked_at' => $date->toIso8601String(),
        ];
    }
}
