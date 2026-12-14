<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role): User
    {
        return User::factory()->create([
            'role' => $role,
            'status' => 'approved',
        ]);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        foreach ([
            '/dashboard',
            '/lembar/buyer/home',
            '/lembar/partner/dashboard',
            '/lembar/courier/dashboard',
            '/lembar/admin/dashboard',
        ] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_roles_can_access_own_routes_and_are_blocked_from_others(): void
    {
        $routes = [
            'pelanggan' => '/lembar/buyer/home',
            'mitra' => '/lembar/partner/dashboard',
            'kurir' => '/lembar/courier/dashboard',
            'admin' => '/lembar/admin/partners',
        ];

        foreach ($routes as $role => $ownUrl) {
            $user = $this->makeUser($role);
            $this->actingAs($user)->get($ownUrl)->assertOk();

            foreach ($routes as $otherRole => $otherUrl) {
                if ($otherRole !== $role) {
                    $this->actingAs($user)->get($otherUrl)->assertForbidden();
                }
            }
        }
    }

    public function test_dashboard_dispatches_by_role(): void
    {
        $this->actingAs($this->makeUser('admin'))->get('/dashboard')->assertOk();
        $this->actingAs($this->makeUser('pelanggan'))->get('/dashboard')->assertRedirect('/lembar/buyer/home');
        $this->actingAs($this->makeUser('mitra'))->get('/dashboard')->assertRedirect('/lembar/partner/dashboard');
        $this->actingAs($this->makeUser('kurir'))->get('/dashboard')->assertRedirect('/lembar/courier/dashboard');
    }
}
