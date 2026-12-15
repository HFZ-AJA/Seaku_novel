<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(array $overrides = [], bool $admin = false): User
    {
        static $seq = 0;
        $seq++;

        $user = User::create(array_merge([
            'member_code' => 'ADMIN-TEST-' . $seq,
            'name' => 'Penguji ' . $seq,
            'email' => "admintest{$seq}@example.com",
            'password' => 'password123',
        ], $overrides));

        if ($admin) {
            $user->forceFill(['role' => 'admin'])->save();
        }

        return $user;
    }

    public function test_guest_is_redirected_to_login_when_accessing_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_regular_user_gets_403_when_accessing_admin(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = $this->createUser(admin: true);

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_regular_user_cannot_toggle_role(): void
    {
        $user = $this->createUser();
        $target = $this->createUser();

        $this->actingAs($user)
            ->post(route('admin.users.role', $target))
            ->assertForbidden();
    }

    public function test_admin_can_toggle_another_users_role(): void
    {
        $admin = $this->createUser(admin: true);
        $target = $this->createUser();

        $this->actingAs($admin)
            ->post(route('admin.users.role', $target))
            ->assertRedirect(route('admin.users'));

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'role' => 'admin',
        ]);
    }
}
