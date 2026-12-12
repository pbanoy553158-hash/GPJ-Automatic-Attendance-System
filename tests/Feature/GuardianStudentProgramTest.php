<?php

namespace Tests\Feature;

use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuardianStudentProgramTest extends TestCase
{
    use RefreshDatabase;

    public function test_guardian_student_card_displays_registered_program_instead_of_course(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->createStudent();

        $this->actingAs($user)
            ->get(route('guardians.create'))
            ->assertOk()
            ->assertSee('Registered Program', false)
            ->assertSee('student-card-program', false)
            ->assertDontSee('Legacy Course', false);
    }

    public function test_guardian_details_display_registered_program_instead_of_course(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $student = $this->createStudent();

        $guardian = Guardian::create([
            'full_name' => 'Test Guardian',
            'contact_number' => '09123456789',
            'is_active' => true,
        ]);

        $guardian->students()->attach($student->id, [
            'relationship' => 'Parent',
            'is_primary' => false,
        ]);

        $this->actingAs($user)
            ->get(route('guardians.show', $guardian))
            ->assertOk()
            ->assertSee('Registered Program', false)
            ->assertDontSee('Legacy Course', false)
            ->assertDontSee('Course not specified', false);
    }

    public function test_student_table_displays_registered_program_instead_of_legacy_course(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->createStudent();

        $this->actingAs($user)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Program / Year', false)
            ->assertSee('Registered Program', false)
            ->assertDontSee('Legacy Course', false);
    }

    private function createStudent(): Student
    {
        return Student::create([
            'student_id' => 'GUARDIAN-001',
            'first_name' => 'Test',
            'last_name' => 'Student',
            'program' => 'Registered Program',
            'course' => 'Legacy Course',
            'year_level' => '2nd Year',
            'enrollment_status' => 'active',
        ]);
    }
}
