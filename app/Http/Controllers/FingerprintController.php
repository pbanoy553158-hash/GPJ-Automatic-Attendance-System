<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Device;
use App\Models\FingerprintTemplate;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;

class FingerprintController extends Controller
{
    /**
     * Maximum time an authorization remains valid.
     */
    private const AUTHORIZATION_TTL = 600;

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
     * New registration does not require edit authorization.
     */
    public function create(Request $request): View
    {
        $students = Student::where('enrollment_status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $devices = Device::where('is_active', true)
            ->orderBy('name')
            ->get();

        $selectedStudentId = $request->query('student_id');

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

        $device = $this->getRegistrationDevice();

        return view('fingerprints.create', [
            'fingerprint' => new FingerprintTemplate(),

            'students' => $students,
            'selectedStudent' => $selectedStudentId,
            'selectedStudentId' => $selectedStudentId,

            'devices' => $devices,
            'registrationDevice' => $device,
            'registrationDeviceId' => $device?->device_id,
            'deviceAvailable' => $device !== null,

            'editing' => false,
            'isEdit' => false,
            'isAuthorized' => false,
        ]);
    }

    /**
     * Save a fingerprint mapping through the regular form.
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
     * This USB registration workflow does not require edit authorization.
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
     *
     * Every time this page is opened, previous authorization
     * for this fingerprint is cleared.
     */
    public function edit(
        Request $request,
        FingerprintTemplate $fingerprint
    ): Response {
        abort_unless(
            $request->user()?->isAdmin(),
            403,
            'Only an administrator can edit registered fingerprint credentials.'
        );

        // Require fresh password authorization on every edit-page visit.
        $request->session()->forget(
            $this->authorizationSessionKey($fingerprint)
        );

        $students = Student::orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $devices = Device::orderBy('name')->get();

        $response = response()->view('fingerprints.edit', [
            'fingerprint' => $fingerprint,
            'students' => $students,
            'devices' => $devices,
            'isAuthorized' => false,
            'editing' => true,
            'isEdit' => true,
        ]);

        $response->headers->set(
            'Cache-Control',
            'no-store, no-cache, must-revalidate, max-age=0'
        );
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }

    /**
     * Verify the administrator's current account password.
     */
    public function authorizeEdit(
        Request $request,
        FingerprintTemplate $fingerprint
    ): JsonResponse {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'authorized' => false,
                'message' => 'Your session has expired. Please log in again.',
            ], 401);
        }

        if (!$user->isAdmin()) {
            return response()->json([
                'authorized' => false,
                'message' => 'Only an administrator can authorize this edit.',
            ], 403);
        }

        $validated = $request->validate([
            'password' => [
                'required',
                'string',
            ],
        ], [
            'password.required' => 'Please enter your administrator password.',
        ]);

        if (!Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'authorized' => false,
                'message' => 'The administrator password is incorrect.',
            ], 422);
        }

        $request->session()->put(
            $this->authorizationSessionKey($fingerprint),
            now()->timestamp
        );

        return response()->json([
            'authorized' => true,
            'message' => 'Authorization successful. You may now edit this fingerprint mapping.',
        ]);
    }

    /**
     * Update fingerprint mapping.
     * Authorization is checked again on the server before saving.
     */
    public function update(
        Request $request,
        FingerprintTemplate $fingerprint
    ): RedirectResponse {
        abort_unless(
            $request->user()?->isAdmin(),
            403,
            'Only an administrator can update registered fingerprint credentials.'
        );

        if (!$this->hasValidEditAuthorization($request, $fingerprint)) {
            $request->session()->forget(
                $this->authorizationSessionKey($fingerprint)
            );

            return redirect()
                ->route('fingerprints.edit', $fingerprint)
                ->withErrors([
                    'authorization' =>
                        'Please verify your administrator password before editing this fingerprint mapping.',
                ]);
        }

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
                'sometimes',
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

        $newStatus = $validated['status'] ?? $fingerprint->status;

        try {
            DB::transaction(function () use (
                $fingerprint,
                $validated,
                $newStatus
            ) {
                $fingerprint->update([
                    'student_id' => $validated['student_id'],
                    'device_id' => $validated['device_id'],
                    'template_id' => $validated['template_id'],
                    'status' => $newStatus,
                    'deactivated_at' => $newStatus === 'inactive'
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

        } catch (QueryException $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'template_id' =>
                        'The fingerprint mapping could not be updated. The template slot may already be assigned to another record.',
                ]);
        }

        // Consume authorization after a successful update.
        $request->session()->forget(
            $this->authorizationSessionKey($fingerprint)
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
     * Generate the authorization session key for a specific fingerprint.
     */
    private function authorizationSessionKey(
        FingerprintTemplate $fingerprint
    ): string {
        return 'fingerprint_edit_authorized_' . $fingerprint->getKey();
    }

    /**
     * Check whether this fingerprint has a valid authorization.
     */
    private function hasValidEditAuthorization(
        Request $request,
        FingerprintTemplate $fingerprint
    ): bool {
        $authorizedAt = $request->session()->get(
            $this->authorizationSessionKey($fingerprint)
        );

        if (!is_numeric($authorizedAt)) {
            return false;
        }

        $authorizedAt = (int) $authorizedAt;
        $currentTime = now()->timestamp;

        if ($authorizedAt > $currentTime) {
            return false;
        }

        return ($currentTime - $authorizedAt) <= self::AUTHORIZATION_TTL;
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
