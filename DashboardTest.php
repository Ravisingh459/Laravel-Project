<?php

namespace Tests\Feature;

use App\Models\Bug;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_admin_sees_admin_panel_dashboard_with_all_bugs(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'System Admin']);

        Bug::factory()->create(['status' => 'Open', 'priority' => 'Critical', 'title' => 'Critical Login Crash']);
        Bug::factory()->create(['status' => 'In Progress', 'priority' => 'High', 'title' => 'API Timeout']);
        Bug::factory()->create(['status' => 'Resolved', 'priority' => 'Medium', 'title' => 'CSS Glitch']);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Admin Panel');
        $response->assertSee('System Admin');
        $response->assertSee('Total Bugs');
        $response->assertSee('Pending');
        $response->assertSee('In Progress');
        $response->assertSee('Resolved');
        $response->assertSee('Critical');
        $response->assertSee('Bug Status Overview');
        $response->assertSee('Recent Bug Reports');
        $response->assertSee('Recent Activities');
        $response->assertSee('Critical Login Crash');
        $response->assertSee('API Timeout');
        $response->assertSee('CSS Glitch');
        $response->assertDontSee('Marwadi University');
    }

    public function test_normal_user_sees_user_portal_dashboard_with_only_own_bugs(): void
    {
        $user = User::factory()->create(['name' => 'Neha Gupta', 'role' => 'user']);

        Bug::factory()->create(['user_id' => $user->id, 'reported_by' => $user->name, 'title' => 'My Own Bug']);
        Bug::factory()->create(['user_id' => null, 'reported_by' => 'Someone Else', 'title' => 'Another Person Bug']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('User Portal');
        $response->assertSee('My Dashboard');
        $response->assertSee('My Total Bugs');
        $response->assertSee('My Own Bug');
        $response->assertDontSee('Another Person Bug');
    }
}
