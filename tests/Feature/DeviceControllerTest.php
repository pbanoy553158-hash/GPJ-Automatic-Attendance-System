<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_device_and_view_its_token_once(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->followingRedirects()
            ->post(route('admin.devices.store'), [
                'device_id' => 'ESP32-TEST-01',
                'name' => 'Main Entrance Scanner',
                'model' => 'DOIT ESP32 DEVKIT V1',
                'location' => 'Main Entrance',
            ]);

        $device = Device::query()
            ->where('device_id', 'ESP32-TEST-01')
            ->firstOrFail();

        $response->assertOk()
            ->assertSee($device->device_token, false);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'device_id' => 'ESP32-TEST-01',
            'status' => 'offline',
            'is_active' => true,
        ]);

        $this->get(route('admin.devices.index'))
            ->assertOk()
            ->assertDontSee($device->device_token, false);
    }

    public function test_staff_cannot_manage_devices(): void
    {
        $staff = User::factory()->create([
            'role' => 'staff',
            'is_active' => true,
        ]);

        $this->actingAs($staff)
            ->get(route('admin.devices.index'))
            ->assertForbidden();
    }

    public function test_admin_can_deactivate_a_device(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $device = Device::create([
            'device_id' => 'ESP32-TEST-02',
            'name' => 'Library Scanner',
            'device_token' => str_repeat('a', 64),
            'status' => 'online',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.devices.toggle-active', $device))
            ->assertRedirect(route('admin.devices.index'));

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'offline',
            'is_active' => false,
            'last_heartbeat_at' => null,
        ]);
    }

    public function test_rotating_a_device_token_invalidates_the_old_token_and_displays_the_new_one_once(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $oldToken = str_repeat('b', 64);
        $device = Device::create([
            'device_id' => 'ESP32-TEST-03',
            'name' => 'Science Lab Scanner',
            'device_token' => $oldToken,
            'status' => 'online',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->followingRedirects()
            ->patch(route('admin.devices.rotate-token', $device));

        $device->refresh();

        $response->assertOk()
            ->assertSee($device->device_id)
            ->assertSee($device->device_token, false);

        $this->assertNotSame($oldToken, $device->device_token);
        $this->assertNull($device->last_heartbeat_at);

        $this->get(route('admin.devices.index'))
            ->assertOk()
            ->assertDontSee($device->device_token, false);
    }
}
