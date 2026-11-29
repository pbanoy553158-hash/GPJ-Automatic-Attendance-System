<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class StudentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Student List
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $students = Student::query()
            ->with([
                'guardians',
                'rfidCards',
            ])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($q) use ($search) {
                    $q->where('student_id', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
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

        return view('students.index', compact('students'));
    }

    /*
    |--------------------------------------------------------------------------
    | Create Student Form
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('students.create', [
            'student' => new Student(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Store Student
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'string',
                'max:255',
                'unique:students,student_id',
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

            'course' => [
                'nullable',
                'string',
                'max:255',
            ],

            'year_level' => [
                'nullable',
                'string',
                'max:100',
            ],

            'section' => [
                'nullable',
                'string',
                'max:100',
            ],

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

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        unset($validated['photo']);

        /*
         * Upload student photo.
         */

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')
                ->store('students', 'public');

            if (!$photoPath) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'photo' => 'Unable to upload the student photo. Please try again.',
                    ]);
            }

            $validated['photo_path'] = $photoPath;
        }

        try {
            Student::create($validated);
        } catch (Throwable $e) {

            // Remove uploaded file if student creation fails.
            if (!empty($validated['photo_path'])) {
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

    /*
    |--------------------------------------------------------------------------
    | Student Details
    |--------------------------------------------------------------------------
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

    /*
    |--------------------------------------------------------------------------
    | Edit Student Form
    |--------------------------------------------------------------------------
    */

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Student
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'string',
                'max:255',
                Rule::unique('students', 'student_id')
                    ->ignore($student->id),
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

            'course' => [
                'nullable',
                'string',
                'max:255',
            ],

            'year_level' => [
                'nullable',
                'string',
                'max:100',
            ],

            'section' => [
                'nullable',
                'string',
                'max:100',
            ],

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

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        unset($validated['photo']);

        $oldPhotoPath = $student->photo_path;
        $newPhotoPath = null;

        /*
         * Upload replacement photo first.
         */

        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')
                ->store('students', 'public');

            if (!$newPhotoPath) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'photo' => 'Unable to upload the new student photo. Please try again.',
                    ]);
            }

            $validated['photo_path'] = $newPhotoPath;
        }

        try {
            $student->update($validated);
        } catch (Throwable $e) {

            // Keep the old photo and remove the new upload if update fails.
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $e;
        }

        /*
         * Delete old photo only after successful update.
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

    /*
    |--------------------------------------------------------------------------
    | Archive Student
    |--------------------------------------------------------------------------
    */

    public function destroy(Student $student)
    {
        // Soft delete only. Keep the student photo and related records.
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student record archived successfully.');
    }
}
