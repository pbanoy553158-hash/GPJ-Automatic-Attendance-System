<?php

namespace Tests\Feature;

use App\Jobs\SendSmsNotification;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Guardian;
use App\Models\Schedule;
use App\Models\SmsTemplate;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class AutoEndAttendanceSessionsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate:fresh', ['--force' => true]);
    }

    public function test_records_scheduled_timeout_and_queues_sms_once_without_a_session(): void
    {
        Queue::fake([SendSmsNotification::class]);
        config(['services.sms.enabled' => true]);
        $this->travelTo(Carbon::parse(
            '2026-12-03 12:05:00',
            'Asia/Manila'
        ));

        $this->enableTimeoutSms();

        $schedule = $this->createSchedule();
        $student = $this->createStudent('TIMEOUT-001');
        $guardian = Guardian::create([
            'full_name' => 'Test Guardian',
            'contact_number' => '09171234567',
            'sms_consent' => true,
            'is_active' => true,
        ]);
        $student->guardians()->attach($guardian);

        $attendance = Attendance::create([
            'student_id' => $student->id,
            'schedule_id' => $schedule->id,
            'attendance_date' => '2026-12-03',
            'time_in' => '2026-12-03 08:00:00',
            'status' => 'present',
        ]);

        $absentStudent = $this->createStudent('TIMEOUT-002');
        $absentAttendance = Attendance::create([
            'student_id' => $absentStudent->id,
            'schedule_id' => $schedule->id,
            'attendance_date' => '2026-12-03',
            'status' => 'absent',
            'verification_method' => 'system',
        ]);

        $this->artisan('attendance:auto-end-sessions')->assertSuccessful();
        $this->artisan('attendance:auto-end-sessions')->assertSuccessful();

        $attendance->refresh();
        $this->assertSame(
            '2026-12-03 12:00:00',
            $attendance->time_out->format('Y-m-d H:i:s')
        );
        $this->assertSame(240, $attendance->duration_minutes);
        $this->assertDatabaseCount('attendance_sessions', 0);
        $this->assertDatabaseHas('sms_notifications', [
            'attendance_id' => $attendance->id,
            'event_type' => 'time_out',
            'status' => 'pending',
            'recipient' => '639171234567',
        ]);
        $this->assertDatabaseCount('sms_notifications', 1);
        $this->assertDatabaseHas('attendance', [
            'id' => $absentAttendance->id,
            'time_out' => null,
            'duration_minutes' => null,
        ]);
        Queue::assertPushed(SendSmsNotification::class, 1);
    }

    public function test_does_not_time_out_attendance_before_the_schedule_end(): void
    {
        Queue::fake([SendSmsNotification::class]);
        config(['services.sms.enabled' => true]);
        $this->travelTo(Carbon::parse(
            '2026-12-03 11:59:00',
            'Asia/Manila'
        ));

        $this->enableTimeoutSms();

        $schedule = $this->createSchedule();
        $student = $this->createStudent('TIMEOUT-003');
        $attendance = Attendance::create([
            'student_id' => $student->id,
            'schedule_id' => $schedule->id,
            'attendance_date' => '2026-12-03',
            'time_in' => '2026-12-03 08:00:00',
            'status' => 'present',
        ]);

        $this->artisan('attendance:auto-end-sessions')->assertSuccessful();

        $this->assertDatabaseHas('attendance', [
            'id' => $attendance->id,
            'time_out' => null,
            'duration_minutes' => null,
        ]);
        $this->assertDatabaseCount('sms_notifications', 0);
        Queue::assertNothingPushed();
    }

    public function test_records_overnight_timeout_and_ends_the_matching_session(): void
    {
        $schedule = $this->createSchedule([
            'school_start_time' => '22:00:00',
            'attendance_start_time' => '21:30:00',
            'time_out_time' => '01:00:00',
        ]);
        $student = $this->createStudent('TIMEOUT-004');
        $attendance = Attendance::create([
            'student_id' => $student->id,
            'schedule_id' => $schedule->id,
            'attendance_date' => '2026-12-03',
            'time_in' => '2026-12-03 22:30:00',
            'status' => 'present',
        ]);
        $session = AttendanceSession::create([
            'schedule_id' => $schedule->id,
            'attendance_date' => '2026-12-03',
            'status' => 'active',
            'started_at' => '2026-12-03 21:30:00',
        ]);

        $this->travelTo(Carbon::parse(
            '2026-12-04 00:59:00',
            'Asia/Manila'
        ));
        $this->artisan('attendance:auto-end-sessions')->assertSuccessful();

        $this->assertDatabaseHas('attendance', [
            'id' => $attendance->id,
            'time_out' => null,
        ]);
        $this->assertDatabaseHas('attendance_sessions', [
            'id' => $session->id,
            'status' => 'active',
            'ended_at' => null,
        ]);

        $this->travelTo(Carbon::parse(
            '2026-12-04 01:00:00',
            'Asia/Manila'
        ));
        $this->artisan('attendance:auto-end-sessions')->assertSuccessful();

        $this->assertDatabaseHas('attendance', [
            'id' => $attendance->id,
            'time_out' => '2026-12-04 01:00:00',
            'duration_minutes' => 150,
        ]);
        $this->assertDatabaseHas('attendance_sessions', [
            'id' => $session->id,
            'status' => 'ended',
            'ended_at' => '2026-12-04 01:00:00',
        ]);
    }

    private function createSchedule(array $overrides = []): Schedule
    {
        return Schedule::create(array_merge([
            'name' => 'Timeout Test Schedule',
            'course' => 'Test Course',
            'year_level' => '1st Year',
            'section' => 'A',
            'classroom' => 'Room 1',
            'school_start_time' => '08:00:00',
            'attendance_start_time' => '07:30:00',
            'late_threshold' => '08:15:00',
            'attendance_cutoff' => '09:00:00',
            'time_out_time' => '12:00:00',
            'school_days' => ['Thursday'],
        ], $overrides));
    }

    private function createStudent(string $studentId): Student
    {
        return Student::create([
            'student_id' => $studentId,
            'first_name' => 'Test',
            'last_name' => 'Student',
            'enrollment_status' => 'active',
        ]);
    }

    private function enableTimeoutSms(): void
    {
        DB::table('settings')->insert([
            'key' => 'sms_enabled',
            'value' => '1',
            'group' => 'notifications',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        SmsTemplate::create([
            'event_type' => 'time_out',
            'name' => 'Time Out',
            'message' => '{student_name} {status} at {time}',
            'is_enabled' => true,
        ]);
    }
}
