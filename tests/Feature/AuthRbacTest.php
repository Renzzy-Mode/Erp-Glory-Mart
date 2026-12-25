<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_user_can_login_get_profile_and_logout(): void
    {
        $login = $this->postJson('/api/auth/login', [
            'email' => 'admin@glorymart.test',
            'password' => 'password',
        ]);

        $login->assertOk()
            ->assertJsonStructure(['token', 'user' => ['id', 'email', 'role', 'location']]);

        $token = $login->json('token');

        $this->withToken($token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'admin@glorymart.test');

        $this->withToken($token)
            ->postJson('/api/auth/logout')
            ->assertOk();
    }

    public function test_blocked_user_cannot_login(): void
    {
        $user = User::where('email', 'admin@glorymart.test')->first();
        $user->update(['is_blocked' => true]);

        $this->postJson('/api/auth/login', [
            'email' => 'admin@glorymart.test',
            'password' => 'password',
        ])->assertForbidden();
    }

    public function test_permission_middleware_blocks_unauthorized_role(): void
    {
        $kasirRole = Role::where('name', 'kasir')->first();

        $kasir = User::create([
            'name' => 'Kasir Test',
            'email' => 'kasir@glorymart.test',
            'password' => Hash::make('password'),
            'role_id' => $kasirRole->id,
            'is_blocked' => false,
        ]);

        $this->actingAs($kasir, 'sanctum')
            ->getJson('/api/users')
            ->assertForbidden();

        $admin = User::where('email', 'admin@glorymart.test')->first();

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/users')
            ->assertOk();
    }

    public function test_admin_cannot_block_self_or_modify_admin_role_permissions(): void
    {
        $admin = User::where('email', 'admin@glorymart.test')->first();
        $adminRole = Role::where('name', 'admin_sistem')->first();

        $this->actingAs($admin, 'sanctum')
            ->putJson("/api/users/{$admin->id}", ['is_blocked' => true])
            ->assertUnprocessable();

        $this->actingAs($admin, 'sanctum')
            ->putJson("/api/roles/{$adminRole->id}/permissions", ['permission_ids' => []])
            ->assertUnprocessable();

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/activity-logs')
            ->assertOk();
    }
}
