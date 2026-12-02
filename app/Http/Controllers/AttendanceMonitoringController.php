<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceLog;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AttendanceMonitoringController extends Controller
{
    private const SESSION_CACHE_KEY = 'attendance.active_session';

    public function index(Request $request)
    {
        $logs = $this->filteredLogs($request)
            ->paginate(15)
            ->withQueryString();

        $attendances = $this->attendanceRecords($request)->get();

        $summary = $this->getSummary();

        $schedules = Schedule::where('is_active', true)
            ->orderBy('name')
            ->get();

        $activeSession = Cache::get(self::SESSION_CACHE_KEY);

        $activeScheduleId = is_array($activeSession)
            ? ($activeSession['schedule_id'] ?? null)
            : null;

        $activeSchedule = $activeScheduleId
            ? Schedule::find($activeScheduleId)
            : null;

        $latestLogId = AttendanceLog::max('id') ?? 0;

        return view('monitoring.index', compact(
            'logs',
            'attendances',
            'summary',
            'schedules',
            'activeSession',
            'activeSchedule',
            'activeScheduleId',
            'latestLogId'
        ));
    }

    public function startAttendance(Request $request)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Only administrators can start attendance.'
        );

        $validated = $request->validate([
            'schedule_id' => ['required', 'integer', 'exists:schedules,id'],
        ]);

        $schedule = Schedule::whereKey($validated['schedule_id'])
            ->where('is_active', true)
            ->first();

        if (!$schedule) {
            return response()->json([
                'success' => false,
                'message' => 'The selected schedule is inactive or unavailable.',
            ], 422);
        }

        Cache::forever(self::SESSION_CACHE_KEY, [
            'schedule_id' => $schedule->id,
            'schedule_name' => $schedule->name,
            'started_at' => now()->toDateTimeString(),
            'started_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Attendance has started.',
            'schedule' => [
                'id' => $schedule->id,
                'name' => $schedule->name,
            ],
        ]);
    }

    public function stopAttendance()
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Only administrators can stop attendance.'
        );

        Cache::forget(self::SESSION_CACHE_KEY);

        return response()->json([
            'success' => true,
            'message' => 'Attendance has been stopped.',
        ]);
    }

    public function feed(Request $request)
    {
        $logs = $this->filteredLogs($request)
            ->paginate(15)
            ->withQueryString();

        $attendances = $this->attendanceRecords($request)->get();

        $summary = $this->getSummary();

        $lastEventId = (int) $request->input('last_event_id', 0);

        $newLog = AttendanceLog::with(['student', 'device'])
            ->where('id', '>', $lastEventId)
            ->orderByDesc('id')
            ->first();

        $latestEvent = null;

        if ($newLog) {
            $metadata = $newLog->metadata ?? [];

            if (is_string($metadata)) {
                $metadata = json_decode($metadata, true) ?: [];
            }

            $studentData = $metadata['student'] ?? null;

            $latestEvent = [
                'id' => $newLog->id,
                'result' => $newLog->result,
                'message' => $newLog->message,
                'event_at' => $newLog->event_at?->format('M d, Y h:i:s A'),
                'student' => $studentData ?: (
                    $newLog->student ? [
                        'name' => $newLog->student->full_name,
                        'student_id' => $newLog->student->student_id,
                        'course' => $newLog->student->course,
                        'year_level' => $newLog->student->year_level,
                        'section' => $newLog->student->section,
                    ] : null
                ),
                'attendance_recorded' => (bool) (
                    $metadata['attendance_recorded'] ?? false
                ),
                'action' => $metadata['action'] ?? 'rejected',
                'attendance' => $metadata['attendance'] ?? null,
            ];
        }

        $activeSession = Cache::get(self::SESSION_CACHE_KEY);

        return response()->json([
            'html' => view(
                'monitoring.partials.logs',
                compact('logs')
            )->render(),

            'attendance_html' => view(
                'monitoring.partials.attendance',
                compact('attendances')
            )->render(),

            'summary' => $summary,
            'latest_event' => $latestEvent,
            'active_session' => $activeSession,
            'updated_at' => now()->format('M d, Y h:i:s A'),
        ]);
    }

    private function filteredLogs(Request $request): Builder
    {
        $query = AttendanceLog::with(['student', 'device']);

        if (in_array($request->input('result'), ['verified', 'rejected'], true)) {
            $query->where('result', $request->input('result'));
        }

        if ($request->filled('date')) {
            $query->whereDate('event_at', $request->input('date'));
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function (Builder $builder) use ($search) {
                $builder
                    ->where('rfid_uid', 'like', "%{$search}%")
                    ->orWhere('fingerprint_template_id', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhereHas('student', function (Builder $studentQuery) use ($search) {
                        $studentQuery
                            ->where('student_id', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('middle_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('device', function (Builder $deviceQuery) use ($search) {
                        $deviceQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('device_id', 'like', "%{$search}%");
                    });
            });
        }

        return $query->orderByDesc('event_at')->orderByDesc('id');
    }

    private function attendanceRecords(Request $request): Builder
    {
        $query = Attendance::with(['student', 'schedule', 'device']);

        $date = $request->input('date') ?: today()->toDateString();

        $query->whereDate('attendance_date', $date);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->whereHas('student', function (Builder $studentQuery) use ($search) {
                $studentQuery
                    ->where('student_id', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        return $query->orderByDesc('time_in')->orderByDesc('id');
    }

    private function getSummary(): array
    {
        $todayLogs = AttendanceLog::query()
            ->whereDate('event_at', today());

        $todayAttendance = Attendance::query()
            ->whereDate('attendance_date', today());

        $studentsInside = (clone $todayAttendance)
            ->whereNotNull('time_in')
            ->whereNull('time_out')
            ->count();

        return [
            'total_events' => (clone $todayLogs)->count(),
            'verified' => (clone $todayLogs)->where('result', 'verified')->count(),
            'rejected' => (clone $todayLogs)->where('result', 'rejected')->count(),
            'attendance_entries' => (clone $todayAttendance)->count(),
            'students_inside' => $studentsInside,
            'classroom_power' => $studentsInside > 0 ? 'ON' : 'OFF',
        ];
    }
}
