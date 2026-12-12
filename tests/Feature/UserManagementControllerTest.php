<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_staff_account_with_a_hashed_password(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Attendance Staff',
                'email' => 'staff@example.test',
                'role' => 'staff',
                'is_active' => '1',
                'password' => 'Strong-password-123',
                'password_confirmation' => 'Strong-password-123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $staff = User::query()
            ->where('email', 'staff@example.test')
            ->firstOrFail();

        $this->assertDatabaseHas('users', [
            'id' => $staff->id,
            'name' => 'Attendance Staff',
            'role' => 'staff',
            'is_active' => true,
        ]);

        $this->assertTrue(
            Hash::check('Strong-password-123', $staff->password)
        );
    }

    public function test_staff_cannot_access_user_management(): void
    {
        $staff = User::factory()->create([
            'role' => 'staff',
            'is_active' => true,
        ]);

        $this->actingAs($staff)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admin_cannot_demote_or_deactivate_their_own_account(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => 'staff',
                'is_active' => '0',
            ])
            ->assertSessionHasErrors('role');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    public function test_updating_a_user_without_a_password_preserves_the_existing_password(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $staff = User::factory()->create([
            'role' => 'staff',
            'is_active' => true,
            'password' => 'Old-password-123',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $staff), [
                'name' => 'Updated Staff',
                'email' => $staff->email,
                'role' => 'staff',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.users.index'));

        $staff->refresh();

        $this->assertSame('Updated Staff', $staff->name);
        $this->assertTrue(Hash::check('Old-password-123', $staff->password));
    }
}
