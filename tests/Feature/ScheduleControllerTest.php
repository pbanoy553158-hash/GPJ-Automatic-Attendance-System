<?php

namespace Tests\Feature;

use App\Models\Schedule;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_schedule_matches_registered_students_using_program_abbreviations(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $student = Student::create([
            'student_id' => 'SCHEDULE-001',
            'first_name' => 'Registered',
            'last_name' => 'Student',
            'program' => 'BS Information Technology',
            'year_level' => '3rd Year',
            'enrollment_status' => 'active',
        ]);

        $configuredProgramStudent = Student::create([
            'student_id' => 'SCHEDULE-002',
            'first_name' => 'Configured',
            'last_name' => 'Student',
            'program' => 'Bachelor of Science in Information Technology',
            'year_level' => '3rd Year',
            'enrollment_status' => 'active',
        ]);

        $this->actingAs($user)
            ->get(route('schedules.create'))
            ->assertOk()
            ->assertSee('Registered Student', false)
            ->assertSee('Configured Student', false)
            ->assertSee('ID: SCHEDULE-001', false)
            ->assertSee('data-program="bs information technology"', false)
            ->assertSee(
                'data-program-value="Bachelor of Science in Information Technology"',
                false
            );

        $this->actingAs($user)
            ->post(route('schedules.store'), [
                'program' => 'BS Information Technology',
                'year_level' => '3rd Year',
                'course' => 'IT 301 - Networking 2',
                'classroom' => '201',
                'class_end_month' => 'December',
                'school_start_time' => '08:00',
                'attendance_start_time' => '07:30',
                'late_threshold' => '08:15',
                'attendance_cutoff' => '09:00',
                'time_out_time' => '12:00',
                'school_days' => ['Monday'],
                'academic_year' => '2026-2027',
                'semester' => '1st Semester',
                'is_active' => true,
                'student_ids' => [$student->id, $configuredProgramStudent->id],
            ])
            ->assertRedirect(route('schedules.index'));

        $schedule = Schedule::query()
            ->where('program', 'Bachelor of Science in Information Technology')
            ->firstOrFail();

        $this->assertDatabaseHas('schedule_student', [
            'schedule_id' => $schedule->id,
            'student_id' => $student->id,
        ]);

        $this->assertDatabaseHas('schedule_student', [
            'schedule_id' => $schedule->id,
            'student_id' => $configuredProgramStudent->id,
        ]);
    }
}
