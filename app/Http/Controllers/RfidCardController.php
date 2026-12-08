<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Device;
use App\Models\RfidCard;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Database\QueryException;
use Throwable;

class RfidCardController extends Controller
{
    private const AUTHORIZATION_TTL = 600;

    /**
     * Display RFID cards.
     * Defaults to Active; users can switch to Inactive.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'active');

        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = 'active';
        }

        $query = RfidCard::with([
            'student' => function ($studentQuery) {
                $studentQuery->withTrashed();
            },
        ])->where('status', $status);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('uid', 'like', "%{$search}%")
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

        $cards = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalCards = RfidCard::count();

        $activeCards = RfidCard::where('status', 'active')->count();

        $inactiveCards = RfidCard::where('status', 'inactive')->count();

        return view('rfid.index', compact(
            'cards',
            'totalCards',
            'activeCards',
            'inactiveCards',
            'status'
        ));
    }

    /**
     * Display RFID registration page.
     */
    public function create(): View
    {
        $card = new RfidCard();

        $students = Student::where('enrollment_status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $devices = Device::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('rfid.form', [
            'card' => $card,
            'students' => $students,
            'devices' => $devices,
            'isEdit' => false,
            'isAuthorized' => false,
        ]);
    }

    /**
     * Check that a student is not archived and has active enrollment.
     */
    private function studentCanReceiveCredential(int $studentId): bool
    {
        $student = Student::withTrashed()->find($studentId);

        return $student !== null
            && !$student->trashed()
            && $student->enrollment_status === 'active';
    }

    /**
     * Store a new RFID card.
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
            'uid' => [
                'required',
                'string',
                'max:255',
            ],
        ], [
            'student_id.required' => 'Please select a student.',
            'student_id.exists' => 'The selected student is not active or does not exist.',
            'uid.required' => 'Please scan an RFID card first.',
        ]);

        if (!$this->studentCanReceiveCredential((int) $validated['student_id'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'student_id' => 'Archived or inactive students cannot receive RFID registrations.',
                ]);
        }

        $uid = strtoupper(
            preg_replace('/[^A-Fa-f0-9]/', '', $validated['uid'])
        );

        if (!in_array(strlen($uid), [8, 14, 20], true)) {
            return back()
                ->withInput()
                ->withErrors([
                    'uid' => 'The captured RFID UID has an invalid format. Please scan the card again.',
                ]);
        }

        if (RfidCard::where('uid', $uid)->exists()) {
            return back()
                ->withInput()
                ->withErrors([
                    'uid' => 'This RFID card is already registered to a student.',
                ]);
        }

        try {
            $rfid = DB::transaction(function () use ($validated, $uid) {
                if (!$this->studentCanReceiveCredential((int) $validated['student_id'])) {
                    throw new \RuntimeException(
                        'The selected student is archived or inactive.'
                    );
                }

                $card = RfidCard::create([
                    'student_id' => $validated['student_id'],
                    'uid' => $uid,
                    'status' => 'active',
                    'registered_at' => now(),
                    'deactivated_at' => null,
                    'student_archive_deactivated' => false,
                ]);

                $this->writeAuditLog(
                    'create',
                    $card,
                    null,
                    $this->rfidAuditValues($card),
                    'Registered a new RFID card and assigned it to a student.'
                );

                return $card;
            });
        } catch (QueryException $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'registration' => 'The RFID card could not be registered. Please check whether this UID is already registered.',
                ]);
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'student_id' => $e->getMessage(),
                ]);
        }

        return redirect()
            ->route('fingerprints.create', [
                'student_id' => $validated['student_id'],
            ])
            ->with(
                'success',
                'RFID card successfully registered! Continue with fingerprint enrollment.'
            );
    }

    /**
     * Display RFID edit page.
     */
    public function edit(
        Request $request,
        RfidCard $rfid
    ): Response {
        abort_unless(
            $request->user()?->isAdmin(),
            403,
            'Only an administrator can edit registered RFID credentials.'
        );

        $request->session()->forget(
            $this->authorizationSessionKey($rfid)
        );

        $students = Student::where('enrollment_status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $devices = Device::where('is_active', true)
            ->orderBy('name')
            ->get();

        $response = response()->view('rfid.form', [
            'card' => $rfid,
            'students' => $students,
            'devices' => $devices,
            'isEdit' => true,
            'isAuthorized' => false,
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
        RfidCard $rfid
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
            $this->authorizationSessionKey($rfid),
            now()->timestamp
        );

        return response()->json([
            'authorized' => true,
            'message' => 'Authorization successful. You may now edit this RFID card.',
        ]);
    }

    /**
     * Update an existing RFID card.
     */
    public function update(
        Request $request,
        RfidCard $rfid
    ): RedirectResponse {
        abort_unless(
            $request->user()?->isAdmin(),
            403,
            'Only an administrator can update registered RFID credentials.'
        );

        if (!$this->hasValidEditAuthorization($request, $rfid)) {
            $request->session()->forget(
                $this->authorizationSessionKey($rfid)
            );

            return redirect()
                ->route('rfid.edit', $rfid)
                ->withErrors([
                    'authorization' => 'Please verify your administrator password before editing this RFID card.',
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
            'uid' => [
                'required',
                'string',
                'max:255',
            ],
            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ], [
            'student_id.required' => 'Please select a student.',
            'student_id.exists' => 'The selected student is not active or does not exist.',
            'uid.required' => 'The RFID UID is required.',
            'status.required' => 'Please select an RFID card status.',
        ]);

        if (!$this->studentCanReceiveCredential((int) $validated['student_id'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'student_id' => 'Archived or inactive students cannot be assigned an active RFID credential.',
                ]);
        }

        $uid = strtoupper(
            preg_replace('/[^A-Fa-f0-9]/', '', $validated['uid'])
        );

        if (!in_array(strlen($uid), [8, 14, 20], true)) {
            return back()
                ->withInput()
                ->withErrors([
                    'uid' => 'The RFID UID has an invalid format.',
                ]);
        }

        $duplicate = RfidCard::where('uid', $uid)
            ->where('id', '!=', $rfid->id)
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'uid' => 'This RFID UID is already registered to another card.',
                ]);
        }

        $newStatus = $validated['status'];

        try {
            DB::transaction(function () use (
                $rfid,
                $validated,
                $uid,
                $newStatus
            ) {
                $rfid->refresh();

                $oldValues = $this->rfidAuditValues($rfid);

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

                $rfid->update([
                    'student_id' => $student->id,
                    'uid' => $uid,
                    'status' => $newStatus,
                    'deactivated_at' => $newStatus === 'inactive'
                        ? ($rfid->deactivated_at ?? now())
                        : null,

                    'student_archive_deactivated' => false,
                ]);

                $rfid->refresh();

                $this->writeAuditLog(
                    'update',
                    $rfid,
                    $oldValues,
                    $this->rfidAuditValues($rfid),
                    'Updated RFID card information, student assignment, or status.'
                );
            });
        } catch (QueryException $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'registration' => 'The RFID card information could not be updated. Please check the UID and try again.',
                ]);
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'student_id' => $e->getMessage(),
                ]);
        }

        $request->session()->forget(
            $this->authorizationSessionKey($rfid)
        );

        return redirect()
            ->route('rfid.index', ['status' => $newStatus])
            ->with(
                'success',
                'RFID card information updated successfully.'
            );
    }

    /**
     * Deactivate RFID card manually.
     */
    public function destroy(RfidCard $rfid): RedirectResponse
    {
        if ($rfid->status === 'inactive') {
            return redirect()
                ->route('rfid.index', ['status' => 'inactive'])
                ->with('info', 'This RFID card is already inactive.');
        }

        DB::transaction(function () use ($rfid) {
            $oldValues = $this->rfidAuditValues($rfid);

            $rfid->update([
                'status' => 'inactive',
                'deactivated_at' => now(),
                'student_archive_deactivated' => false,
            ]);

            $rfid->refresh();

            $this->writeAuditLog(
                'deactivate',
                $rfid,
                $oldValues,
                $this->rfidAuditValues($rfid),
                'Manually deactivated an RFID card. Its registration history was retained.'
            );
        });

        return redirect()
            ->route('rfid.index', ['status' => 'inactive'])
            ->with(
                'success',
                'RFID card deactivated. Its registration history was retained.'
            );
    }

    /**
     * Reactivate RFID card.
     * Do not allow activation for archived or inactive students.
     */
    public function activate(RfidCard $rfid): RedirectResponse
    {
        if ($rfid->status === 'active') {
            return redirect()
                ->route('rfid.index', ['status' => 'active'])
                ->with('info', 'This RFID card is already active.');
        }

        $student = Student::withTrashed()->find($rfid->student_id);

        if (
            !$student ||
            $student->trashed() ||
            $student->enrollment_status !== 'active'
        ) {
            return redirect()
                ->route('rfid.index', ['status' => 'inactive'])
                ->with(
                    'error',
                    'This RFID card cannot be activated because its student is archived or inactive. Restore or reactivate the student first.'
                );
        }

        DB::transaction(function () use ($rfid) {
            $oldValues = $this->rfidAuditValues($rfid);

            $rfid->update([
                'status' => 'active',
                'deactivated_at' => null,
                'student_archive_deactivated' => false,
            ]);

            $rfid->refresh();

            $this->writeAuditLog(
                'activate',
                $rfid,
                $oldValues,
                $this->rfidAuditValues($rfid),
                'Reactivated an RFID card.'
            );
        });

        return redirect()
            ->route('rfid.index', ['status' => 'active'])
            ->with('success', 'RFID card reactivated successfully.');
    }

    /**
     * Prepare RFID information for audit records.
     */
    private function rfidAuditValues(RfidCard $rfid): array
    {
        return [
            'student_id' => $rfid->student_id,
            'uid' => $rfid->uid,
            'status' => $rfid->status,
            'registered_at' => $rfid->registered_at,
            'deactivated_at' => $rfid->deactivated_at,
            'student_archive_deactivated' => (bool) $rfid->student_archive_deactivated,
        ];
    }

    /**
     * Write RFID activity to the audit log.
     *
     * Audit failures are reported without interrupting
     * the main RFID operation.
     */
    private function writeAuditLog(
        string $action,
        RfidCard $rfid,
        ?array $oldValues,
        ?array $newValues,
        string $description
    ): void {
        try {
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'module' => 'rfid',
                'record_type' => RfidCard::class,
                'record_id' => $rfid->id,
                'description' => $description,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * Generate the authorization session key for a specific RFID card.
     */
    private function authorizationSessionKey(RfidCard $rfid): string
    {
        return 'rfid_edit_authorized_' . $rfid->getKey();
    }

    /**
     * Check whether this RFID card has a valid authorization.
     */
    private function hasValidEditAuthorization(
        Request $request,
        RfidCard $rfid
    ): bool {
        $authorizedAt = $request->session()->get(
            $this->authorizationSessionKey($rfid)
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
}
