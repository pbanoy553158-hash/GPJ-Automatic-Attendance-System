<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class StudentController extends Controller
{
    /**
     * Get the configured UM degree programs.
     *
     * Configuration:
     * config/um_programs.php
     *
     * The program names are the top-level keys.
     */
    private function getProgramCourses(): array
    {
        $programs = config('um_programs', []);

        return is_array($programs) ? $programs : [];
    }

    /**
     * Get the program options required by the student forms.
     */
    private function studentFormData(Student $student): array
    {
        $programCourses = $this->getProgramCourses();

        return [
            'student' => $student,
            'programCourses' => $programCourses,
            'programOptions' => array_keys($programCourses),
        ];
    }

    /**
     * Normalize a typed program value to its configured name.
     *
     * This supports capitalization and whitespace differences.
     * Partial or misspelled values are not silently assigned to a
     * different program. The autocomplete field should provide
     * suggestions and let the admin select the correct program.
     */
    private function normalizeProgramInput(Request $request): void
    {
        $typedProgram = trim((string) $request->input('program', ''));

        if ($typedProgram === '') {
            return;
        }

        foreach (array_keys($this->getProgramCourses()) as $configuredProgram) {
            $configuredProgram = trim((string) $configuredProgram);

            if (mb_strtolower($typedProgram) === mb_strtolower($configuredProgram)) {
                $request->merge([
                    'program' => $configuredProgram,
                ]);

                return;
            }
        }
    }

    /**
     * Student registration and editing validation rules.
     *
     * IMPORTANT:
     * - Program is required.
     * - Program must match a configured UM program.
     * - Course is intentionally not required or validated.
     * - Existing students.course values are preserved.
     */
    private function studentValidationRules(
        Request $request,
        ?Student $student = null
    ): array {
        $programOptions = array_keys($this->getProgramCourses());

        return [
            'student_id' => [
                'required',
                'string',
                'max:255',
                $student
                    ? Rule::unique('students', 'student_id')->ignore($student->id)
                    : Rule::unique('students', 'student_id'),
            ],

            'first_name' => [
                'required',
                'string',
                'max:255',
            ],

            'middle_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'last_name' => [
                'required',
                'string',
                'max:255',
            ],

            'gender' => [
                'nullable',
                'string',
                'max:50',
            ],

            'date_of_birth' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],

            /*
            |--------------------------------------------------------------------------
            | Program
            |--------------------------------------------------------------------------
            |
            | The admin selects a configured UM degree program.
            | The searchable input must submit the exact configured name.
            |
            */

            'program' => [
                'required',
                'string',
                'max:255',
                Rule::in($programOptions),
            ],

            /*
            |--------------------------------------------------------------------------
            | Year Level
            |--------------------------------------------------------------------------
            */

            'year_level' => [
                'nullable',
                'string',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Contact Information
            |--------------------------------------------------------------------------
            */

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'contact_number' => [
                'nullable',
                'string',
                'max:30',
            ],

            /*
            |--------------------------------------------------------------------------
            | Enrollment Information
            |--------------------------------------------------------------------------
            */

            'enrollment_status' => [
                'required',
                Rule::in([
                    'active',
                    'inactive',
                    'graduated',
                    'transferred',
                ]),
            ],

            'registration_date' => [
                'nullable',
                'date',
            ],

            /*
            |--------------------------------------------------------------------------
            | Student Photo
            |--------------------------------------------------------------------------
            */

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    /**
     * Display active or archived students.
     */
    public function index(Request $request)
    {
        $showArchived = $request->boolean('archived');

        /*
         * Repair credentials belonging to previously archived students.
         */
        if ($showArchived) {
            DB::transaction(function () {
                $this->deactivateCredentialsOfArchivedStudents();
            });
        }

        $query = Student::query()
            ->with([
                'guardians',
                'rfidCards',
            ]);

        if ($showArchived) {
            $query->onlyTrashed();
        }

        $students = $query
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($q) use ($search) {
                    $q->where('student_id', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('program', 'like', "%{$search}%")

                        // Retain search compatibility with legacy records.
                        ->orWhere('course', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where(
                    'enrollment_status',
                    $request->status
                );
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $activeCount = Student::count();
        $archivedCount = Student::onlyTrashed()->count();

        return view('students.index', compact(
            'students',
            'showArchived',
            'activeCount',
            'archivedCount'
        ));
    }

    /**
     * Show student registration form.
     */
    public function create()
    {
        return view(
            'students.create',
            $this->studentFormData(new Student)
        );
    }

    /**
     * Register a student.
     */
    public function store(Request $request)
    {
        $this->normalizeProgramInput($request);

        $validated = $request->validate(
            $this->studentValidationRules($request)
        );

        /*
         * Remove the uploaded file from database attributes.
         */
        unset($validated['photo']);

        /*
         * Upload student photo.
         */
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')
                ->store('students', 'public');

            if (! $photoPath) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'photo' => 'Unable to upload the student photo. Please try again.',
                    ]);
            }

            $validated['photo_path'] = $photoPath;
        }

        try {
            $student = DB::transaction(function () use ($validated) {
                /*
                 * Only validated fields are saved.
                 * No course value is required or inserted.
                 */
                $student = Student::create($validated);

                $this->logStudentActivity(
                    action: 'created',
                    student: $student,
                    description: "Registered student: {$this->studentName($student)}",
                    newValues: $this->studentAuditValues($student)
                );

                return $student;
            });
        } catch (Throwable $e) {
            if (! empty($validated['photo_path'])) {
                Storage::disk('public')->delete(
                    $validated['photo_path']
                );
            }

            throw $e;
        }

        return redirect()
            ->route('students.index')
            ->with('success', 'Student registered successfully.');
    }

    /**
     * Display student details.
     */
    public function show(Student $student)
    {
        $student->load([
            'guardians',
            'rfidCards',
            'fingerprintTemplates',
            'attendance' => function ($query) {
                $query->latest()->limit(10);
            },
        ]);

        return view('students.show', compact('student'));
    }

    /**
     * Show student editing form.
     */
    public function edit(Student $student)
    {
        return view(
            'students.edit',
            $this->studentFormData($student)
        );
    }

    /**
     * Update student information.
     */
    public function update(Request $request, Student $student)
    {
        $this->normalizeProgramInput($request);

        $validated = $request->validate(
            $this->studentValidationRules($request, $student)
        );

        /*
         * Remove uploaded file from database attributes.
         */
        unset($validated['photo']);

        $oldPhotoPath = $student->photo_path;
        $newPhotoPath = null;

        /*
         * Upload replacement photo if provided.
         */
        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')
                ->store('students', 'public');

            if (! $newPhotoPath) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'photo' => 'Unable to upload the new student photo. Please try again.',
                    ]);
            }

            $validated['photo_path'] = $newPhotoPath;
        }

        try {
            DB::transaction(function () use (
                $student,
                $validated
            ) {
                $student->refresh();

                /*
                 * Capture old values for audit logging.
                 */
                $oldValues = $this->studentAuditValues(
                    $student,
                    array_keys($validated)
                );

                /*
                 * Update only validated fields.
                 * The legacy course column is not changed.
                 */
                $student->update($validated);
                $student->refresh();

                /*
                 * Capture updated values.
                 */
                $newValues = $this->studentAuditValues(
                    $student,
                    array_keys($validated)
                );

                $this->logStudentActivity(
                    action: 'updated',
                    student: $student,
                    description: "Updated student information: {$this->studentName($student)}",
                    oldValues: $oldValues,
                    newValues: $newValues
                );
            });
        } catch (Throwable $e) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $e;
        }

        /*
         * Delete old photo only after successful database update.
         */
        if (
            $newPhotoPath &&
            $oldPhotoPath &&
            $oldPhotoPath !== $newPhotoPath
        ) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student information updated successfully.');
    }

    /**
     * Archive a student and deactivate all currently active credentials.
     */
    public function destroy(Student $student)
    {
        DB::transaction(function () use ($student) {
            $lockedStudent = Student::whereKey($student->id)
                ->lockForUpdate()
                ->firstOrFail();

            $studentValues = $this->studentAuditValues(
                $lockedStudent
            );

            /*
             * Deactivate active RFID and fingerprint credentials.
             * Existing manually inactive credentials are untouched.
             */
            $this->deactivateStudentCredentials(
                $lockedStudent->id
            );

            /*
             * Soft-delete the student.
             */
            $lockedStudent->delete();

            $this->logStudentActivity(
                action: 'archived',
                student: $lockedStudent,
                description: "Archived student: {$this->studentName($lockedStudent)}. Active RFID and fingerprint credentials were also deactivated.",
                oldValues: $studentValues,
                newValues: [
                    'status' => 'archived',
                    'credentials' => 'Active credentials deactivated',
                ]
            );
        });

        return redirect()
            ->route('students.index')
            ->with(
                'success',
                'Student archived successfully. Their active RFID cards and fingerprint credentials have also been deactivated.'
            );
    }

    /**
     * Restore an archived student and reactivate only
     * credentials automatically deactivated by archiving.
     */
    public function restore($id)
    {
        DB::transaction(function () use ($id) {
            $student = Student::onlyTrashed()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $studentValues = $this->studentAuditValues($student);

            /*
             * Ensure credentials are properly marked before restoring.
             */
            $this->deactivateStudentCredentials($student->id);

            /*
             * Restore the student.
             */
            $student->restore();

            $now = now();

            /*
             * Reactivate only automatically archive-deactivated RFID cards.
             */
            DB::table('rfid_cards')
                ->where('student_id', $student->id)
                ->where('status', 'inactive')
                ->where('student_archive_deactivated', true)
                ->update([
                    'status' => 'active',
                    'deactivated_at' => null,
                    'student_archive_deactivated' => false,
                    'updated_at' => $now,
                ]);

            /*
             * Reactivate only automatically archive-deactivated fingerprints.
             * Original device_id and template_id remain unchanged.
             */
            DB::table('fingerprint_templates')
                ->where('student_id', $student->id)
                ->where('status', 'inactive')
                ->where('student_archive_deactivated', true)
                ->update([
                    'status' => 'active',
                    'deactivated_at' => null,
                    'student_archive_deactivated' => false,
                    'updated_at' => $now,
                ]);

            $this->logStudentActivity(
                action: 'restored',
                student: $student,
                description: "Restored student: {$this->studentName($student)}. Automatically archive-deactivated credentials were reactivated.",
                oldValues: [
                    ...$studentValues,
                    'status' => 'archived',
                ],
                newValues: [
                    ...$this->studentAuditValues($student),
                    'status' => 'active',
                    'credentials' => 'Automatically archive-deactivated credentials reactivated',
                ]
            );
        });

        return redirect()
            ->route('students.index', ['archived' => 1])
            ->with(
                'success',
                'Student restored successfully. Credentials automatically deactivated during archiving have also been restored.'
            );
    }

    /**
     * Deactivate currently active credentials for one student.
     *
     * The marker distinguishes archive deactivation from
     * manual credential deactivation.
     */
    private function deactivateStudentCredentials(int $studentId): void
    {
        $now = now();

        DB::table('rfid_cards')
            ->where('student_id', $studentId)
            ->where('status', 'active')
            ->update([
                'status' => 'inactive',
                'deactivated_at' => $now,
                'student_archive_deactivated' => true,
                'updated_at' => $now,
            ]);

        DB::table('fingerprint_templates')
            ->where('student_id', $studentId)
            ->where('status', 'active')
            ->update([
                'status' => 'inactive',
                'deactivated_at' => $now,
                'student_archive_deactivated' => true,
                'updated_at' => $now,
            ]);
    }

    /**
     * Repair credentials belonging to all previously archived students.
     *
     * Only active credentials are changed.
     * Manually inactive credentials remain untouched.
     */
    private function deactivateCredentialsOfArchivedStudents(): void
    {
        $archivedStudentIds = Student::onlyTrashed()
            ->select('id');

        $now = now();

        DB::table('rfid_cards')
            ->whereIn('student_id', $archivedStudentIds)
            ->where('status', 'active')
            ->update([
                'status' => 'inactive',
                'deactivated_at' => $now,
                'student_archive_deactivated' => true,
                'updated_at' => $now,
            ]);

        $archivedStudentIds = Student::onlyTrashed()
            ->select('id');

        DB::table('fingerprint_templates')
            ->whereIn('student_id', $archivedStudentIds)
            ->where('status', 'active')
            ->update([
                'status' => 'inactive',
                'deactivated_at' => $now,
                'student_archive_deactivated' => true,
                'updated_at' => $now,
            ]);
    }

    /**
     * Prepare student information for audit records.
     */
    private function studentAuditValues(
        Student $student,
        ?array $fields = null
    ): array {
        $values = [
            'student_id' => $student->student_id,
            'first_name' => $student->first_name,
            'middle_name' => $student->middle_name,
            'last_name' => $student->last_name,
            'gender' => $student->gender,
            'date_of_birth' => $student->date_of_birth,
            'program' => $student->program,

            // Retained for legacy audit history.
            'course' => $student->course,

            'year_level' => $student->year_level,
            'email' => $student->email,
            'contact_number' => $student->contact_number,
            'enrollment_status' => $student->enrollment_status,
            'registration_date' => $student->registration_date,
            'photo_path' => $student->photo_path,
        ];

        if ($fields !== null) {
            return array_intersect_key(
                $values,
                array_flip($fields)
            );
        }

        return $values;
    }

    /**
     * Get the student's display name.
     */
    private function studentName(Student $student): string
    {
        $name = trim(implode(' ', array_filter([
            $student->first_name,
            $student->middle_name,
            $student->last_name,
        ])));

        return $name !== '' ? $name : 'Unknown Student';
    }

    /**
     * Save a student activity to the audit_logs table.
     *
     * Audit failures are reported without interrupting
     * the main student operation.
     */
    private function logStudentActivity(
        string $action,
        Student $student,
        string $description,
        array $oldValues = [],
        array $newValues = []
    ): void {
        try {
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'module' => 'Students',
                'record_type' => class_basename($student),
                'record_id' => $student->getKey(),
                'description' => $description,
                'old_values' => $oldValues ?: null,
                'new_values' => $newValues ?: null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
