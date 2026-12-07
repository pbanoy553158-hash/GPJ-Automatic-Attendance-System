<?php

namespace App\Http\Controllers;

use App\Models\SmsNotification;
use Illuminate\Http\Request;

class SmsNotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = SmsNotification::with([
            'student',
            'guardian',
            'attendance',
        ])->latest();

        // Search by recipient, message, student name, or student ID.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('recipient', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($studentQuery) use ($search) {
                        $studentQuery->where('student_id', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('guardian', function ($guardianQuery) use ($search) {
                        $guardianQuery->where('full_name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by SMS status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by notification event.
        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        // Filter by date.
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $notifications = $query
            ->paginate(10)
            ->withQueryString();

        // Summary counts use the entire table, not just filtered results.
        $totalSms = SmsNotification::count();

        $pendingSms = SmsNotification::whereIn('status', [
            'pending',
            'queued',
        ])->count();

        $sentSms = SmsNotification::where('status', 'sent')->count();

        $deliveredSms = SmsNotification::where('status', 'delivered')->count();

        $failedSms = SmsNotification::where('status', 'failed')->count();

        $eventTypes = SmsNotification::query()
            ->select('event_type')
            ->distinct()
            ->orderBy('event_type')
            ->pluck('event_type');

        return view('module.sms.index', compact(
            'notifications',
            'totalSms',
            'pendingSms',
            'sentSms',
            'deliveredSms',
            'failedSms',
            'eventTypes'
        ));
    }
}
