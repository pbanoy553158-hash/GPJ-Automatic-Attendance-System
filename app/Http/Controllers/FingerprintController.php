<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Device;
use App\Models\FingerprintTemplate;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class FingerprintController extends Controller
{
    /**
     * Display all fingerprint templates.
     */
    public function index(Request $request): View
    {
        $query = FingerprintTemplate::with(['student'])
            ->orderByDesc('registered_at');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('template_id', 'like', "%{$search}%")
                    ->orWhere('device_id', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($studentQuery) use ($search) {
                        $studentQuery->where('student_id', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $templates = $query->paginate(15)->withQueryString();

        $totalTemplates = FingerprintTemplate::count();

        $activeTemplates = FingerprintTemplate::where(
            'status',
            'active'
        )->count();

        $inactiveTemplates = FingerprintTemplate::where(
            'status',
            'inactive'
        )->count();

        return view('fingerprints.index', compact(
            'templates',
            'totalTemplates',
            'activeTemplates',
            'inactiveTemplates'
        ));
    }

    /**
     * Display the manual registration form.
     *
     * This remains available for administrative mapping.
     * The actual USB enrollment will use registerFromDevice().
     */
    public function create(): View
    {
        $students = Student::where('enrollment_status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $devices = Device::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('fingerprints.create', compact(
            'students',
            'devices'
        ));
    }

    /**
     * Manually store a fingerprint mapping.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id')
                    ->where('enrollment_status', 'active'),
            ],

            'device_id' => [
                'required',
                'string',
                Rule::exists('devices', 'device_id')
                    ->where('is_active', true),
            ],

            'template_id' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],
        ]);

        $slotExists = FingerprintTemplate::where(
            'device_id',
            $validated['device_id']
        )
            ->where('template_id', $validated['template_id'])
            ->exists();

        if ($slotExists) {
            return back()
                ->withInput()
                ->withErrors([
                    'template_id' =>
                        'This template ID already has a mapping on this device.',
                ]);
        }

        $fingerprint = DB::transaction(function () use ($validated) {
            return FingerprintTemplate::create([
                'student_id' => $validated['student_id'],
                'device_id' => $validated['device_id'],
                'template_id' => $validated['template_id'],
                'status' => 'active',
                'registered_at' => now(),
                'deactivated_at' => null,
            ]);
        });

        $this->writeAuditLog(
            'create',
            $fingerprint,
            null,
            $fingerprint->toArray(),
            'Manually registered fingerprint template mapping.'
        );

        return redirect()
            ->route('fingerprints.index')
            ->with('success', 'Fingerprint template registered successfully.');
    }

    /**
     * Save a fingerprint after successful USB enrollment.
     *
     * RFID IS NOT REQUIRED HERE.
     *
     * The local USB bridge reports the template ID after the AS608
     * successfully enrolls and stores the fingerprint.
     */
    public function registerFromDevice(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id')
                    ->where('enrollment_status', 'active'),
            ],

            'device_id' => [
                'required',
                'string',
                Rule::exists('devices', 'device_id')
                    ->where('is_active', true),
            ],

            'template_id' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],
        ]);

        // Prevent assigning an occupied AS608 template slot twice.
        $slotExists = FingerprintTemplate::where(
            'device_id',
            $validated['device_id']
        )
            ->where('template_id', $validated['template_id'])
            ->exists();

        if ($slotExists) {
            return response()->json([
                'success' => false,
                'message' => 'This fingerprint template ID is already registered on this device.',
            ], 409);
        }

        try {
            $fingerprint = DB::transaction(function () use ($validated) {
                return FingerprintTemplate::create([
                    'student_id' => $validated['student_id'],
                    'device_id' => $validated['device_id'],
                    'template_id' => $validated['template_id'],
                    'status' => 'active',
                    'registered_at' => now(),
                    'deactivated_at' => null,
                ]);
            });

            $this->writeAuditLog(
                'create',
                $fingerprint,
                null,
                $fingerprint->toArray(),
                'Fingerprint successfully enrolled through USB and linked to student.'
            );

            $fingerprint->load('student');

            return response()->json([
                'success' => true,
                'message' => 'Fingerprint successfully registered and linked to the student.',
                'data' => [
                    'fingerprint_id' => $fingerprint->id,
                    'student_id' => $fingerprint->student_id,
                    'student_name' => $fingerprint->student
                        ? trim(
                            $fingerprint->student->first_name . ' ' .
                            $fingerprint->student->last_name
                        )
                        : null,
                    'device_id' => $fingerprint->device_id,
                    'template_id' => $fingerprint->template_id,
                    'status' => $fingerprint->status,
                    'registered_at' => $fingerprint->registered_at,
                ],
            ], 201);

        } catch (\Illuminate\Database\QueryException $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'The fingerprint could not be saved. Please check whether this template ID is already registered.',
            ], 500);
        }
    }

    /**
     * Display the edit form.
     */
    public function edit(FingerprintTemplate $fingerprint): View
    {
        $students = Student::orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $devices = Device::orderBy('name')
            ->get();

        return view('fingerprints.edit', compact(
            'fingerprint',
            'students',
            'devices'
        ));
    }

    /**
     * Update a fingerprint mapping.
     */
    public function update(
        Request $request,
        FingerprintTemplate $fingerprint
    ): RedirectResponse {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id')
                    ->where('enrollment_status', 'active'),
            ],

            'device_id' => [
                'required',
                'string',
                Rule::exists('devices', 'device_id')
                    ->where('is_active', true),
            ],

            'template_id' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],

            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ]);

        $slotExists = FingerprintTemplate::where(
            'device_id',
            $validated['device_id']
        )
            ->where('template_id', $validated['template_id'])
            ->where('id', '!=', $fingerprint->id)
            ->exists();

        if ($slotExists) {
            return back()
                ->withInput()
                ->withErrors([
                    'template_id' =>
                        'This template ID is already mapped to another record on this device.',
                ]);
        }

        $oldValues = $fingerprint->toArray();

        $fingerprint->update([
            'student_id' => $validated['student_id'],
            'device_id' => $validated['device_id'],
            'template_id' => $validated['template_id'],
            'status' => $validated['status'],
            'deactivated_at' => $validated['status'] === 'inactive'
                ? ($fingerprint->deactivated_at ?? now())
                : null,
        ]);

        $this->writeAuditLog(
            'update',
            $fingerprint,
            $oldValues,
            $fingerprint->fresh()->toArray(),
            'Updated fingerprint template mapping.'
        );

        return redirect()
            ->route('fingerprints.index')
            ->with('success', 'Fingerprint mapping updated successfully.');
    }

    /**
     * Deactivate a fingerprint mapping.
     */
    public function destroy(
        FingerprintTemplate $fingerprint
    ): RedirectResponse {
        if ($fingerprint->status === 'inactive') {
            return redirect()
                ->route('fingerprints.index')
                ->with('info', 'This fingerprint is already inactive.');
        }

        $oldValues = $fingerprint->toArray();

        $fingerprint->update([
            'status' => 'inactive',
            'deactivated_at' => now(),
        ]);

        $this->writeAuditLog(
            'deactivate',
            $fingerprint,
            $oldValues,
            $fingerprint->fresh()->toArray(),
            'Deactivated fingerprint mapping.'
        );

        return redirect()
            ->route('fingerprints.index')
            ->with('success', 'Fingerprint mapping deactivated successfully.');
    }

    /**
     * Reactivate a fingerprint mapping.
     */
    public function activate(
        FingerprintTemplate $fingerprint
    ): RedirectResponse {
        if ($fingerprint->status === 'active') {
            return redirect()
                ->route('fingerprints.index')
                ->with('info', 'This fingerprint is already active.');
        }

        $oldValues = $fingerprint->toArray();

        $fingerprint->update([
            'status' => 'active',
            'deactivated_at' => null,
        ]);

        $this->writeAuditLog(
            'activate',
            $fingerprint,
            $oldValues,
            $fingerprint->fresh()->toArray(),
            'Reactivated fingerprint mapping.'
        );

        return redirect()
            ->route('fingerprints.index')
            ->with('success', 'Fingerprint mapping activated successfully.'
        );
    }

    /**
     * Record changes in the audit log.
     */
    private function writeAuditLog(
        string $action,
        FingerprintTemplate $fingerprint,
        ?array $oldValues,
        ?array $newValues,
        string $description
    ): void {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'module' => 'fingerprints',
            'record_type' => FingerprintTemplate::class,
            'record_id' => $fingerprint->id,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
