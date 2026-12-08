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
    private const AUTHORIZATION_TTL = 600;

    /**
     * Display fingerprint templates.
     * Defaults to Active; users can switch to Inactive.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'active');

        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = 'active';
        }

        $query = FingerprintTemplate::with([
            'student' => function ($studentQuery) {
                $studentQuery->withTrashed();
            },
        ])->orderByDesc('registered_at');

        $query->where('status', $status);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('template_id', 'like', "%{$search}%")
                    ->orWhere('device_id', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($studentQuery) use ($search) {
                        $studentQuery->withTrashed()
                            ->where(function ($studentSearch) use ($search) {
                                $studentSearch
                                    ->where('student_id', 'like', "%{$search}%")
                                    ->orWhere('first_name', 'like', "%{$search}%")
                                    ->orWhere('last_name', 'like', "%{$search}%");
                            });
                    });
            });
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
            'inactiveTemplates',
            'status'
        ));
    }

    /**
     * Resolve the ESP32 device used for registration.
     */
    private function getRegistrationDevice(
        ?string $requestedDeviceId = null
    ): ?Device {
        if (
            $requestedDeviceId !== null &&
            trim($requestedDeviceId) !== ''
        ) {
            return Device::where(
                'device_id',
                trim($requestedDeviceId)
            )
                ->where('is_active', true)
                ->first();
        }

        $configuredDeviceId = config(
            'services.attendance.device_id',
            'ESP32-ATTENDANCE-01'
        );

        $device = Device::where(
            'device_id',
            $configuredDeviceId
        )
            ->where('is_active', true)
            ->first();

        if ($device) {
            return $device;
        }

        $activeDevices = Device::where('is_active', true)->get();

        return $activeDevices->count() === 1
            ? $activeDevices->first()
            : null;
    }

    /**
     * Display the add fingerprint form.
     *
     * Uses the same Blade file as the edit form:
     * resources/views/fingerprints/form.blade.php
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

        return view('fingerprints.form', [
            'fingerprint' => new FingerprintTemplate(),

            'students' => $students,
            'devices' => $devices,

            'selectedStudent' => $selectedStudentId,
            'selectedStudentId' => $selectedStudentId,

            'registrationDevice' => $device,
            'registrationDeviceId' => $device?->device_id,
            'deviceAvailable' => $device !== null,

            'editing' => false,
            'isEdit' => false,
            'isAuthorized' => false,
        ]);
    }

    /**
     * Confirm that a student exists, is not archived,
     * and has an active enrollment status.
     */
    private function studentCanReceiveCredential(int $studentId): bool
    {
        $student = Student::withTrashed()->find($studentId);

        return $student !== null
            && !$student->trashed()
            && $student->enrollment_status === 'active';
    }

    /**
     * Save a fingerprint mapping through the regular form.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id')
                    ->where('enrollment_status', 'active')
                    ->whereNull('deleted_at'),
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
        ]);

        if (!$this->studentCanReceiveCredential(
            (int) $validated['student_id']
        )) {
            return back()
                ->withInput()
                ->withErrors([
                    'student_id' => 'Archived or inactive students cannot receive fingerprint registrations.',
                ]);
        }

        $device = $this->getRegistrationDevice(
            $validated['device_id']
        );

        if (!$device) {
            return back()
                ->withInput()
                ->withErrors([
                    'device_id' => 'The selected ESP32 device is not available or is inactive. Please select an active device.',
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
                    'template_id' => 'This fingerprint template slot is already registered on the selected ESP32. Do not reuse this slot until its existing sensor and database mapping have been checked.',
                ]);
        }

        try {
            $fingerprint = DB::transaction(function () use (
                $validated,
                $device
            ) {
                if (!$this->studentCanReceiveCredential(
                    (int) $validated['student_id']
                )) {
                    throw new \RuntimeException(
                        'The selected student is archived or inactive.'
                    );
                }

                return FingerprintTemplate::create([
                    'student_id' => $validated['student_id'],
                    'device_id' => $device->device_id,
                    'template_id' => $validated['template_id'],
                    'status' => 'active',
                    'registered_at' => now(),
                    'deactivated_at' => null,
                    'student_archive_deactivated' => false,
                ]);
            });

            $this->writeAuditLog(
                'create',
                $fingerprint,
                null,
                $fingerprint->toArray(),
                'Registered fingerprint template using the ESP32 device selected in the registration form.'
            );
        } catch (QueryException $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'template_id' => 'The fingerprint template could not be saved. The template slot may already be registered.',
                ]);
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'student_id' => $e->getMessage(),
                ]);
        }

        return redirect()
            ->route('fingerprints.index', ['status' => 'active'])
            ->with('success', 'Fingerprint template registered successfully.');
    }

    /**
     * Automatically save a fingerprint after receiving ENROLL_OK:<id>.
     */
    public function registerFromDevice(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id')
                    ->where('enrollment_status', 'active')
                    ->whereNull('deleted_at'),
            ],

            'template_id' => [
                'required',
                'integer',
                'min:1',
                'max:200',
            ],

            'device_id' => [
                'sometimes',
                'required',
                'string',
                Rule::exists('devices', 'device_id')
                    ->where('is_active', true),
            ],
        ]);

        if (!$this->studentCanReceiveCredential(
            (int) $validated['student_id']
        )) {
            return response()->json([
                'success' => false,
                'message' => 'Archived or inactive students cannot receive fingerprint registrations.',
            ], 422);
        }

        $device = $this->getRegistrationDevice(
            $validated['device_id'] ?? null
        );

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'No active ESP32 registration device is configured. Select an active device or check your ATTENDANCE_DEVICE_ID setting.',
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
                'message' => 'This fingerprint template slot is already registered on the selected ESP32. Please verify the existing sensor and database mapping before using another slot.',
            ], 409);
        }

        try {
            $fingerprint = DB::transaction(function () use (
                $validated,
                $device
            ) {
                if (!$this->studentCanReceiveCredential(
                    (int) $validated['student_id']
                )) {
                    throw new \RuntimeException(
                        'The selected student is archived or inactive.'
                    );
                }

                return FingerprintTemplate::create([
                    'student_id' => $validated['student_id'],
                    'device_id' => $device->device_id,
                    'template_id' => $validated['template_id'],
                    'status' => 'active',
                    'registered_at' => now(),
                    'deactivated_at' => null,
                    'student_archive_deactivated' => false,
                ]);
            });

            $this->writeAuditLog(
                'create',
                $fingerprint,
                null,
                $fingerprint->toArray(),
                'Fingerprint automatically enrolled through ESP32 USB and linked to the selected student and device.'
            );

            $fingerprint->load([
                'student' => function ($studentQuery) {
                    $studentQuery->withTrashed();
                },
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Fingerprint successfully enrolled and automatically saved.',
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
                'message' => 'The fingerprint was enrolled on the sensor, but Laravel could not save its mapping. Check whether the template slot is already registered.',
            ], 500);
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Display the edit fingerprint form.
     *
     * Uses the same Blade file as the add form.
     * Administrator password authorization is still required.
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

        // Require fresh authorization every time the edit page is opened.
        $request->session()->forget(
            $this->authorizationSessionKey($fingerprint)
        );

        $students = Student::where('enrollment_status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        // Include the original device even if it has since been deactivated.
        $devices = Device::orderBy('name')->get();

        $response = response()->view('fingerprints.form', [
            'fingerprint' => $fingerprint,

            'students' => $students,
            'devices' => $devices,

            'selectedStudent' => $fingerprint->student_id,
            'selectedStudentId' => $fingerprint->student_id,

            'registrationDevice' => null,
            'registrationDeviceId' => $fingerprint->device_id,
            'deviceAvailable' => false,

            'editing' => true,
            'isEdit' => true,
            'isAuthorized' => false,
        ]);

        // Prevent the browser from restoring an already-authorized edit page.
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
            'password' => ['required', 'string'],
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
     *
     * The original device and physical sensor slot cannot be changed.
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
                    'authorization' => 'Please verify your administrator password before editing this fingerprint mapping.',
                ]);
        }

        $validated = $request->validate([
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id')
                    ->where('enrollment_status', 'active')
                    ->whereNull('deleted_at'),
            ],

            'status' => [
                'sometimes',
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ]);

        if (!$this->studentCanReceiveCredential(
            (int) $validated['student_id']
        )) {
            return back()
                ->withInput()
                ->withErrors([
                    'student_id' => 'Archived or inactive students cannot be assigned an active fingerprint credential.',
                ]);
        }

        $newStatus = $validated['status'] ?? $fingerprint->status;

        if (
            $newStatus === 'active' &&
            !$this->studentCanReceiveCredential(
                (int) $validated['student_id']
            )
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'status' => 'A fingerprint credential cannot be activated for an archived or inactive student.',
                ]);
        }

        $oldValues = $fingerprint->toArray();

        try {
            DB::transaction(function () use (
                $fingerprint,
                $validated,
                $newStatus
            ) {
                $student = Student::withTrashed()
                    ->lockForUpdate()
                    ->find($validated['student_id']);

                if (
                    !$student ||
                    $student->trashed() ||
                    $student->enrollment_status !== 'active'
                ) {
                    throw new \RuntimeException(
                        'The selected student is archived or inactive.'
                    );
                }

                $fingerprint->update([
                    'student_id' => $student->id,

                    // Preserve the original ESP32 device.
                    'device_id' => $fingerprint->device_id,

                    // Preserve the physical AS608 template slot.
                    'template_id' => $fingerprint->template_id,

                    'status' => $newStatus,

                    'deactivated_at' => $newStatus === 'inactive'
                        ? ($fingerprint->deactivated_at ?? now())
                        : null,

                    // A manual edit must not be mistaken for an
                    // automatic student-archive deactivation.
                    'student_archive_deactivated' => false,
                ]);
            });

            $this->writeAuditLog(
                'update',
                $fingerprint,
                $oldValues,
                $fingerprint->fresh()->toArray(),
                'Updated fingerprint student assignment or status. Original ESP32 device and fingerprint template slot were preserved.'
            );
        } catch (QueryException $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'student_id' => 'The fingerprint mapping could not be updated. Please try again.',
                ]);
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'student_id' => $e->getMessage(),
                ]);
        }

        $request->session()->forget(
            $this->authorizationSessionKey($fingerprint)
        );

        return redirect()
            ->route('fingerprints.index', ['status' => $newStatus])
            ->with(
                'success',
                'Fingerprint mapping updated successfully. The original ESP32 device and template slot were preserved.'
            );
    }

    /**
     * Deactivate fingerprint mapping manually.
     */
    public function destroy(
        FingerprintTemplate $fingerprint
    ): RedirectResponse {
        if ($fingerprint->status === 'inactive') {
            return redirect()
                ->route('fingerprints.index', ['status' => 'inactive'])
                ->with('info', 'This fingerprint is already inactive.');
        }

        $oldValues = $fingerprint->toArray();

        $fingerprint->update([
            'status' => 'inactive',
            'deactivated_at' => now(),
            'student_archive_deactivated' => false,
        ]);

        $this->writeAuditLog(
            'deactivate',
            $fingerprint,
            $oldValues,
            $fingerprint->fresh()->toArray(),
            'Manually deactivated fingerprint mapping.'
        );

        return redirect()
            ->route('fingerprints.index', ['status' => 'inactive'])
            ->with('success', 'Fingerprint mapping deactivated successfully.');
    }

    /**
     * Reactivate fingerprint mapping.
     *
     * Never allow activation for an archived or inactive student.
     */
    public function activate(
        FingerprintTemplate $fingerprint
    ): RedirectResponse {
        if ($fingerprint->status === 'active') {
            return redirect()
                ->route('fingerprints.index', ['status' => 'active'])
                ->with('info', 'This fingerprint is already active.');
        }

        $student = Student::withTrashed()->find(
            $fingerprint->student_id
        );

        if (
            !$student ||
            $student->trashed() ||
            $student->enrollment_status !== 'active'
        ) {
            return redirect()
                ->route('fingerprints.index', ['status' => 'inactive'])
                ->with(
                    'error',
                    'This fingerprint cannot be activated because its student is archived or inactive. Restore or reactivate the student first.'
                );
        }

        $oldValues = $fingerprint->toArray();

        $fingerprint->update([
            'status' => 'active',
            'deactivated_at' => null,
            'student_archive_deactivated' => false,
        ]);

        $this->writeAuditLog(
            'activate',
            $fingerprint,
            $oldValues,
            $fingerprint->fresh()->toArray(),
            'Manually reactivated fingerprint mapping.'
        );

        return redirect()
            ->route('fingerprints.index', ['status' => 'active'])
            ->with('success', 'Fingerprint mapping reactivated successfully.');
    }

    /**
     * Generate the session key for fingerprint edit authorization.
     */
    private function authorizationSessionKey(
        FingerprintTemplate $fingerprint
    ): string {
        return 'fingerprint_edit_authorized_' . $fingerprint->getKey();
    }

    /**
     * Check whether administrator authorization is still valid.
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
     * Write fingerprint activity to the audit log.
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
