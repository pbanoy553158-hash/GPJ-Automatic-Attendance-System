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
use Illuminate\Database\QueryException;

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
                        $studentQuery
                            ->where('student_id', 'like', "%{$search}%")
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
     * Automatically resolve the ESP32 device used for registration.
     *
     * Preferred device:
     * services.attendance.device_id
     *
     * Default:
     * ESP32-ATTENDANCE-01
     *
     * If the configured device is not found, a fallback is allowed
     * only when exactly one active device exists.
     */
    private function getRegistrationDevice(): ?Device
    {
        $configuredDeviceId = config(
            'services.attendance.device_id',
            'ESP32-ATTENDANCE-01'
        );

        $device = Device::where('device_id', $configuredDeviceId)
            ->where('is_active', true)
            ->first();

        if ($device) {
            return $device;
        }

        $activeDevices = Device::where('is_active', true)->get();

        if ($activeDevices->count() === 1) {
            return $activeDevices->first();
        }

        return null;
    }

    /**
     * Display fingerprint registration.
     *
     * The student is received from the RFID registration redirect.
     * The device is resolved automatically; no device dropdown is needed.
     */
    
    
    public function create(Request $request): View
    {
        // Load active students.
        $students = Student::where('enrollment_status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        // Load active ESP32 devices for the dropdown.
        $devices = Device::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Get student ID passed from successful RFID registration.
        $selectedStudentId = $request->query('student_id');

        // Verify that the selected student exists and is active.
        $selectedStudent = null;

        if ($selectedStudentId) {
            $selectedStudent = $students->firstWhere(
                'id',
                (int) $selectedStudentId
            );

            $selectedStudentId = $selectedStudent
                ? $selectedStudent->id
                : null;
        }

        // Automatically resolve the configured ESP32.
        $device = $this->getRegistrationDevice();

        return view('fingerprints.create', [
            'fingerprint' => new FingerprintTemplate(),

            // Student data.
            'students' => $students,
            'selectedStudent' => $selectedStudentId,
            'selectedStudentId' => $selectedStudentId,

            // Device data.
            'devices' => $devices,
            'registrationDevice' => $device,
            'registrationDeviceId' => $device?->device_id,
            'deviceAvailable' => $device !== null,

            // Form mode.
            'editing' => false,
            'isEdit' => false,
        ]);
    }
    /**
     * Save a fingerprint mapping through the regular form.
     *
     * The ESP32 device is resolved automatically on the server.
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

            'template_id' => [
                'required',
                'integer',
                'min:1',
                'max:200',
            ],
        ]);

        $device = $this->getRegistrationDevice();

        if (!$device) {
            return back()
                ->withInput()
                ->withErrors([
                    'device_id' =>
                        'No active ESP32 registration device is configured. Check your active device record and ATTENDANCE_DEVICE_ID setting.',
                ]);
        }

        $slotExists = FingerprintTemplate::where(
            'device_id',
            $device->device_id
        )
            ->where('template_id', $validated['template_id'])
            ->exists();

        if ($slotExists) {
            return back()
                ->withInput()
                ->withErrors([
                    'template_id' =>
                        'This fingerprint template slot is already registered on the configured ESP32.',
                ]);
        }

        try {
            $fingerprint = DB::transaction(function () use (
                $validated,
                $device
            ) {
                return FingerprintTemplate::create([
                    'student_id' => $validated['student_id'],
                    'device_id' => $device->device_id,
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
                'Registered fingerprint template using the automatically configured ESP32 device.'
            );

        } catch (QueryException $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'template_id' =>
                        'The fingerprint template could not be saved. The template slot may already be registered.',
                ]);
        }

        return redirect()
            ->route('fingerprints.index')
            ->with(
                'success',
                'Fingerprint template registered successfully.'
            );
    }

    /**
     * Automatically save the fingerprint after receiving ENROLL_OK:<id>.
     *
     * The browser sends only the student ID and template ID.
     * The device ID is resolved on the server and cannot be selected
     * or overridden by the browser.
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

            'template_id' => [
                'required',
                'integer',
                'min:1',
                'max:200',
            ],
        ]);

        $device = $this->getRegistrationDevice();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' =>
                    'No active ESP32 registration device is configured. Check your active device record and ATTENDANCE_DEVICE_ID setting.',
            ], 422);
        }

        $slotExists = FingerprintTemplate::where(
            'device_id',
            $device->device_id
        )
            ->where('template_id', $validated['template_id'])
            ->exists();

        if ($slotExists) {
            return response()->json([
                'success' => false,
                'message' =>
                    'This fingerprint template slot is already registered on the configured ESP32. Please enroll again to obtain another available slot.',
            ], 409);
        }

        try {
            $fingerprint = DB::transaction(function () use (
                $validated,
                $device
            ) {
                return FingerprintTemplate::create([
                    'student_id' => $validated['student_id'],
                    'device_id' => $device->device_id,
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
                'Fingerprint automatically enrolled through ESP32 USB and linked to the selected student.'
            );

            $fingerprint->load('student');

            return response()->json([
                'success' => true,
                'message' =>
                    'Fingerprint successfully enrolled and automatically saved.',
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

        } catch (QueryException $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' =>
                    'The fingerprint was enrolled on the sensor, but Laravel could not save its mapping. Check whether the template slot is already registered.',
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

        $devices = Device::orderBy('name')->get();

        return view('fingerprints.edit', compact(
            'fingerprint',
            'students',
            'devices'
        ));
    }

    /**
     * Update fingerprint mapping.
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
                'max:200',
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

        DB::transaction(function () use ($fingerprint, $validated) {
            $fingerprint->update([
                'student_id' => $validated['student_id'],
                'device_id' => $validated['device_id'],
                'template_id' => $validated['template_id'],
                'status' => $validated['status'],
                'deactivated_at' => $validated['status'] === 'inactive'
                    ? ($fingerprint->deactivated_at ?? now())
                    : null,
            ]);
        });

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
     * Deactivate fingerprint mapping.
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
     * Reactivate fingerprint mapping.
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
            ->with('success', 'Fingerprint mapping reactivated successfully.');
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
