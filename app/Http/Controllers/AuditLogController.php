<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    /**
     * All modules supported by the attendance system.
     *
     * Keep these names consistent with the module values
     * written by your controllers when creating audit logs.
     */
    private const MODULES = [
        'Authentication',
        'Dashboard',
        'Students',
        'Guardians',
        'RFID',
        'Fingerprint',
        'Devices',
        'Schedules',
        'Attendance Monitoring',
        'Attendance Records',
        'Classroom Automation',
        'Reports',
        'SMS',
        'Users',
        'Settings',
    ];

    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'module' => ['nullable', 'string', 'max:255'],
            'action' => ['nullable', 'string', 'max:255'],
        ]);

        $query = AuditLog::query()->with('user');

        if (! empty($validated['search'])) {
            $search = trim($validated['search']);

            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('module', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('record_type', 'like', "%{$search}%")
                    ->orWhere('record_id', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if (! empty($validated['module'])) {
            $query->where('module', $validated['module']);
        }

        if (! empty($validated['action'])) {
            $query->where('action', $validated['action']);
        }

        // Always show every supported module in the dropdown.
        $modules = self::MODULES;

        // Actions remain based on actual recorded activities.
        $actions = AuditLog::query()
            ->whereNotNull('action')
            ->where('action', '!=', '')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        $logs = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('audit-logs.index', compact(
            'logs',
            'modules',
            'actions',
            'validated'
        ));
    }
}
