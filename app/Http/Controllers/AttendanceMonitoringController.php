<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class AttendanceMonitoringController extends Controller
{
    /**
     * Display the attendance monitoring page.
     */
    public function index(Request $request)
    {
        $logs = $this->filteredLogs($request)
            ->paginate(15)
            ->withQueryString();

        $summary = $this->getSummary();

        return view('monitoring.index', compact(
            'logs',
            'summary'
        ));
    }

    /**
     * Return refreshed monitoring data for automatic updates.
     */
    public function feed(Request $request)
    {
        $logs = $this->filteredLogs($request)
            ->paginate(15)
            ->withQueryString();

        $summary = $this->getSummary();

        return response()->json([
            'html' => view(
                'monitoring.partials.logs',
                compact('logs')
            )->render(),

            'summary' => $summary,

            'updated_at' => now()->format('M d, Y h:i:s A'),
        ]);
    }

    /**
     * Apply search and filter conditions.
     */
    private function filteredLogs(Request $request): Builder
    {
        $query = AttendanceLog::with([
            'student',
            'device',
        ]);

        $result = $request->input('result');

        if (in_array($result, ['verified', 'rejected'], true)) {
            $query->where('result', $result);
        }

        if ($request->filled('date')) {
            $query->whereDate(
                'event_at',
                $request->input('date')
            );
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function (Builder $builder) use ($search) {
                $builder
                    ->where('event_id', 'like', "%{$search}%")
                    ->orWhere('rfid_uid', 'like', "%{$search}%")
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

        return $query
            ->orderByDesc('event_at')
            ->orderByDesc('id');
    }

    /**
     * Get today's monitoring summary.
     */
    private function getSummary(): array
    {
        $todayLogs = AttendanceLog::query()
            ->whereDate('event_at', today());

        return [
            'total_events' => (clone $todayLogs)->count(),

            'verified' => (clone $todayLogs)
                ->where('result', 'verified')
                ->count(),

            'rejected' => (clone $todayLogs)
                ->where('result', 'rejected')
                ->count(),

            'attendance_entries' => Attendance::query()
                ->whereDate('attendance_date', today())
                ->count(),
        ];
    }
}
