<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_user(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'nama' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'user',
        ]);

        $response->assertRedirect(route('admin.users'));
        $response->assertSessionHas('success', 'Pengguna berhasil ditambahkan.');
        $this->assertDatabaseHas('users', [
            'nama' => 'John Doe',
            'email' => 'john@example.com',
            'role' => 'user',
        ]);
    }

    public function test_admin_can_update_user(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create([
            'nama' => 'Old Name',
            'email' => 'old@example.com',
            'role' => 'user',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.users.update', $user->id_user), [
            'nama' => 'New Name',
            'email' => 'new@example.com',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('admin.users'));
        $response->assertSessionHas('success', 'Pengguna berhasil diperbarui.');
        $this->assertDatabaseHas('users', [
            'id_user' => $user->id_user,
            'nama' => 'New Name',
            'email' => 'new@example.com',
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_update_user_with_new_password(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create([
            'nama' => 'Old Name',
            'email' => 'old@example.com',
            'role' => 'user',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.users.update', $user->id_user), [
            'nama' => 'New Name',
            'email' => 'new@example.com',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('admin.users'));
        $response->assertSessionHas('success', 'Pengguna berhasil diperbarui.');
        $this->assertDatabaseHas('users', [
            'id_user' => $user->id_user,
            'nama' => 'New Name',
            'email' => 'new@example.com',
            'role' => 'admin',
        ]);
        $updatedUser = User::find($user->id_user);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newpassword123', $updatedUser->password_hash));
    }

    public function test_admin_can_delete_user(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $user->id_user));

        $response->assertRedirect(route('admin.users'));
        $response->assertSessionHas('success', 'Pengguna berhasil dihapus.');
        $this->assertDatabaseMissing('users', ['id_user' => $user->id_user]);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin->id_user));

        $response->assertRedirect();
        $response->assertSessionHasErrors(['error' => 'Tidak bisa menghapus akun sendiri.']);
        $this->assertDatabaseHas('users', ['id_user' => $admin->id_user]);
    }

    public function test_unique_email_validation_on_create(): void
    {
        $admin = User::factory()->admin()->create();
        $existingUser = User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'nama' => 'John Doe',
            'email' => 'existing@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'user',
        ]);

        $response->assertSessionHasErrors(['email' => 'Email sudah terdaftar.']);
        $this->assertDatabaseCount('users', 2);
    }

    public function test_unique_email_validation_on_update(): void
    {
        $admin = User::factory()->admin()->create();
        $user1 = User::factory()->create(['email' => 'user1@example.com']);
        $user2 = User::factory()->create(['email' => 'user2@example.com']);

        $response = $this->actingAs($admin)->put(route('admin.users.update', $user2->id_user), [
            'nama' => 'User Two',
            'email' => 'user1@example.com',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'user',
        ]);

        $response->assertSessionHasErrors(['email' => 'Email sudah terdaftar.']);
        $this->assertDatabaseHas('users', ['id_user' => $user2->id_user, 'email' => 'user2@example.com']);
    }

    public function test_non_admin_cannot_access_users_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.users'));

        $response->assertStatus(403);
    }

    public function test_non_admin_cannot_create_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('admin.users.store'), [
            'nama' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'user',
        ]);

        $response->assertStatus(403);
    }

    public function test_non_admin_cannot_update_user(): void
    {
        $user = User::factory()->create();
        $targetUser = User::factory()->create();

        $response = $this->actingAs($user)->put(route('admin.users.update', $targetUser->id_user), [
            'nama' => 'New Name',
            'email' => 'new@example.com',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'user',
        ]);

        $response->assertStatus(403);
    }

    public function test_non_admin_cannot_delete_user(): void
    {
        $user = User::factory()->create();
        $targetUser = User::factory()->create();

        $response = $this->actingAs($user)->delete(route('admin.users.destroy', $targetUser->id_user));

        $response->assertStatus(403);
    }

    public function test_admin_can_create_user_via_form(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), array_merge([
            '_token' => csrf_token(),
        ], [
            'nama' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'user',
        ]));

        $response->assertRedirect(route('admin.users'));
        $response->assertSessionHas('success', 'Pengguna berhasil ditambahkan.');
        $this->assertDatabaseHas('users', [
            'nama' => 'John Doe',
            'email' => 'john@example.com',
            'role' => 'user',
        ]);
    }

    public function test_admin_can_update_user_via_form(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create([
            'nama' => 'Old Name',
            'email' => 'old@example.com',
            'role' => 'user',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.users.update', $user->id_user), array_merge([
            '_method' => 'PUT',
            '_token' => csrf_token(),
        ], [
            'nama' => 'New Name',
            'email' => 'new@example.com',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'admin',
        ]));

        $response->assertRedirect(route('admin.users'));
        $response->assertSessionHas('success', 'Pengguna berhasil diperbarui.');
        $this->assertDatabaseHas('users', [
            'id_user' => $user->id_user,
            'nama' => 'New Name',
            'email' => 'new@example.com',
            'role' => 'admin',
        ]);
    }

    public function test_role_unchanged_when_not_modified_on_update(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create([
            'nama' => 'Old Name',
            'email' => 'old@example.com',
            'role' => 'user',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.users.update', $user->id_user), array_merge([
            '_method' => 'PUT',
            '_token' => csrf_token(),
        ], [
            'nama' => 'Updated Name',
            'email' => 'old@example.com',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'user',
        ]));

        $response->assertRedirect(route('admin.users'));
        $this->assertDatabaseHas('users', [
            'id_user' => $user->id_user,
            'nama' => 'Updated Name',
            'role' => 'user',
        ]);
    }

    public function test_admin_cannot_downgrade_own_role(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.users.update', $admin->id_user), array_merge([
            '_method' => 'PUT',
            '_token' => csrf_token(),
        ], [
            'nama' => $admin->nama,
            'email' => $admin->email,
            'password' => '',
            'password_confirmation' => '',
            'role' => 'user',
        ]));

        $response->assertRedirect();
        $response->assertSessionHasErrors(['role']);
        $this->assertDatabaseHas('users', [
            'id_user' => $admin->id_user,
            'role' => 'admin',
        ]);
    }
}