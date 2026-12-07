<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\RfidCard;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Database\QueryException;

class RfidCardController extends Controller
{
    /**
     * Display registered RFID cards.
     */
    public function index(Request $request): View
    {
        $cards = RfidCard::with('student')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->input('search'));

                $query->where(function ($q) use ($search) {
                    $q->where('uid', 'like', "%{$search}%")
                        ->orWhereHas('student', function ($studentQuery) use ($search) {
                            $studentQuery
                                ->where('student_id', 'like', "%{$search}%")
                                ->orWhere('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('rfid.index', compact('cards'));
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
        ]);
    }

    /**
     * Store RFID card.
     *
     * RFID registration does not require device_id
     * or template_id. Fingerprint registration is
     * handled separately.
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

        /*
         * Normalize RFID UID.
         */
        $uid = strtoupper(
            preg_replace('/[^A-Fa-f0-9]/', '', $validated['uid'])
        );

        /*
         * Validate RFID UID format.
         */
        if (!in_array(strlen($uid), [8, 14, 20], true)) {
            return back()
                ->withInput()
                ->withErrors([
                    'uid' => 'The captured RFID UID has an invalid format. Please scan the card again.',
                ]);
        }

        /*
         * Check duplicate RFID UID.
         */
        if (RfidCard::where('uid', $uid)->exists()) {
            return back()
                ->withInput()
                ->withErrors([
                    'uid' => 'This RFID card is already registered to a student.',
                ]);
        }

        try {
            DB::transaction(function () use ($validated, $uid) {
                RfidCard::create([
                    'student_id' => $validated['student_id'],
                    'uid' => $uid,
                    'status' => 'active',
                    'registered_at' => now(),
                    'deactivated_at' => null,
                ]);
            });

        } catch (QueryException $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'registration' => 'The RFID card could not be registered. Please check whether this UID is already registered.',
                ]);
        }

        /*
         * Automatically proceed to fingerprint registration.
         * Pass the same student ID to the next page.
         */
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
    public function edit(RfidCard $rfid): View
    {
        $students = Student::where('enrollment_status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $devices = Device::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('rfid.form', [
            'card' => $rfid,
            'students' => $students,
            'devices' => $devices,
            'isEdit' => true,
        ]);
    }

    /**
     * Update existing RFID card.
     */
    public function update(
        Request $request,
        RfidCard $rfid
    ): RedirectResponse {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id')
                    ->where('enrollment_status', 'active'),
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

        /*
         * Normalize UID.
         */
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

        /*
         * Check duplicate UID, excluding current card.
         */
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

        $validated['uid'] = $uid;

        $validated['deactivated_at'] =
            $validated['status'] === 'inactive'
                ? ($rfid->deactivated_at ?? now())
                : null;

        $rfid->update($validated);

        return redirect()
            ->route('rfid.index')
            ->with(
                'success',
                'RFID card information updated successfully.'
            );
    }

    /**
     * Deactivate RFID card.
     */
    public function destroy(RfidCard $rfid): RedirectResponse
    {
        if ($rfid->status === 'inactive') {
            return redirect()
                ->route('rfid.index')
                ->with(
                    'info',
                    'This RFID card is already inactive.'
                );
        }

        $rfid->update([
            'status' => 'inactive',
            'deactivated_at' => now(),
        ]);

        return redirect()
            ->route('rfid.index')
            ->with(
                'success',
                'RFID card deactivated. Its registration history was retained.'
            );
    }
}
