<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SystemSettingsControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_school_sms_and_academic_defaults(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'school_name' => 'North Valley College',
                'school_address' => '12 Main Street',
                'school_phone' => '09123456789',
                'school_email' => 'attendance@example.test',
                'academic_year' => '2026-2027',
                'semester' => '1st Semester',
                'sms_enabled' => '1',
            ])
            ->assertRedirect(route('admin.settings.index'));

        $this->assertDatabaseHas('settings', [
            'key' => 'school_name',
            'value' => 'North Valley College',
            'group' => 'school',
        ]);

        $this->assertDatabaseHas('settings', [
            'key' => 'sms_enabled',
            'value' => '1',
            'group' => 'sms',
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('North Valley College');
    }

    public function test_staff_cannot_view_or_change_system_settings(): void
    {
        $staff = User::factory()->create([
            'role' => 'staff',
            'is_active' => true,
        ]);

        $this->actingAs($staff)
            ->get(route('admin.settings.index'))
            ->assertForbidden();

        $this->put(route('admin.settings.update'), [
            'school_name' => 'Unauthorized Change',
            'academic_year' => '2026-2027',
            'semester' => '1st Semester',
            'sms_enabled' => '1',
        ])->assertForbidden();

        $this->assertDatabaseMissing('settings', [
            'key' => 'school_name',
            'value' => 'Unauthorized Change',
        ]);
    }

    public function test_new_schedules_use_configured_academic_defaults(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        Setting::create([
            'key' => 'academic_year',
            'value' => '2026-2027',
            'group' => 'academic',
        ]);

        Setting::create([
            'key' => 'semester',
            'value' => '1st Semester',
            'group' => 'academic',
        ]);

        $this->actingAs($admin)
            ->get(route('schedules.create'))
            ->assertOk()
            ->assertSee('value="2026-2027" selected', false)
            ->assertSee('value="1st Semester" selected', false);
    }
}
