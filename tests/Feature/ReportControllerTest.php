<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_schedule_and_date_filters_are_applied_to_report_tables_and_charts(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $selectedSchedule = $this->createSchedule('Filtered Schedule');
        $otherSchedule = $this->createSchedule('Other Schedule');
        $selectedStudent = $this->createStudent('FILTERED-001');
        $otherStudent = $this->createStudent('OTHER-001');

        $selectedSchedule->students()->attach($selectedStudent);
        $otherSchedule->students()->attach($otherStudent);

        $this->createCompletedSession($selectedSchedule, '2026-12-03');
        $this->createCompletedSession($selectedSchedule, '2026-12-04');
        $this->createCompletedSession($otherSchedule, '2026-12-03');

        Attendance::create([
            'student_id' => $selectedStudent->id,
            'schedule_id' => $selectedSchedule->id,
            'attendance_date' => '2026-12-03',
            'time_in' => '2026-12-03 08:00:00',
            'status' => 'present',
        ]);

        $response = $this->actingAs($user)->get(route('reports.index', [
            'schedule_id' => $selectedSchedule->id,
            'date_from' => '2026-12-03',
            'date_to' => '2026-12-03',
            'report_type' => 'schedule',
        ]));

        $response->assertOk()
            ->assertSee('data-report-type="schedule"', false)
            ->assertViewHas('report', function (array $report) use ($selectedSchedule): bool {
                $this->assertSame(1, $report['summary']['total']);
                $this->assertSame(1, $report['summary']['present']);
                $this->assertSame(1, $report['daily']->count());
                $this->assertSame('2026-12-03', $report['daily']->first()['date']);
                $this->assertSame(1, $report['daily']->first()['present']);
                $this->assertSame(1, $report['schedules']->count());
                $this->assertSame(
                    $selectedSchedule->id,
                    $report['schedules']->first()['schedule_id']
                );
                $this->assertCount(1, $report['rows']);

                return true;
            });
    }

    public function test_exceptions_report_and_csv_only_include_filtered_exception_rows(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $schedule = $this->createSchedule('Exceptions Schedule');
        $presentStudent = $this->createStudent('EXCEPTION-001');
        $absentStudent = $this->createStudent('EXCEPTION-002');

        $schedule->students()->attach([$presentStudent->id, $absentStudent->id]);
        $this->createCompletedSession($schedule, '2026-12-03');

        Attendance::create([
            'student_id' => $presentStudent->id,
            'schedule_id' => $schedule->id,
            'attendance_date' => '2026-12-03',
            'time_in' => '2026-12-03 08:00:00',
            'status' => 'present',
        ]);

        $filters = [
            'schedule_id' => $schedule->id,
            'date_from' => '2026-12-03',
            'date_to' => '2026-12-03',
            'report_type' => 'exceptions',
        ];

        $response = $this->actingAs($user)->get(route('reports.index', $filters));

        $response->assertOk()
            ->assertSee('data-report-type="exceptions"', false)
            ->assertViewHas('report', function (array $report) use ($absentStudent): bool {
                $this->assertCount(1, $report['exceptions']);
                $this->assertSame(
                    $absentStudent->student_id,
                    $report['exceptions']->first()['student_id']
                );

                return true;
            });

        $this->assertStringContainsString(
            'const statusValues = [0,0,1,0,0];',
            $response->getContent()
        );

        $this->actingAs($user)
            ->get(route('reports.export', $filters))
            ->assertDownload('attendance-exceptions-report-2026-12-03-to-2026-12-03.csv')
            ->assertStreamedContent(
                "\xEF\xBB\xBF"
                ."\"Attendance Date\",Schedule,Classroom,Course,\"Year Level\",Section,\"Student ID\",\"Student Name\",\"Attendance Status\",\"Time In\",\"Time Out\",\"Duration (Minutes)\",\"Session Status\"\n"
                ."2026-12-03,\"Exceptions Schedule\",\"Room 1\",\"Test Course\",\"1st Year\",A,EXCEPTION-002,\"Test EXCEPTION-002\",Absent,—,—,—,Completed\n"
            );
    }

    private function createSchedule(string $name): Schedule
    {
        return Schedule::create([
            'name' => $name,
            'course' => 'Test Course',
            'year_level' => '1st Year',
            'section' => 'A',
            'classroom' => 'Room 1',
            'school_start_time' => '08:00:00',
            'attendance_start_time' => '07:30:00',
            'late_threshold' => '08:15:00',
            'attendance_cutoff' => '09:00:00',
            'time_out_time' => '12:00:00',
            'school_days' => ['Monday'],
        ]);
    }

    private function createStudent(string $studentId): Student
    {
        return Student::create([
            'student_id' => $studentId,
            'first_name' => 'Test',
            'last_name' => $studentId,
            'enrollment_status' => 'active',
        ]);
    }

    private function createCompletedSession(Schedule $schedule, string $date): void
    {
        AttendanceSession::create([
            'schedule_id' => $schedule->id,
            'attendance_date' => $date,
            'status' => 'completed',
            'started_at' => "{$date} 07:30:00",
            'ended_at' => "{$date} 12:00:00",
        ]);
    }
}
