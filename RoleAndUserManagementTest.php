<?php

namespace Tests\Feature;

use App\Models\Bug;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAndUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_newly_registered_user_receives_user_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Tester User',
            'email' => 'tester@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'tester@example.com',
            'role' => 'user',
        ]);
    }

    public function test_normal_user_can_report_bug_with_forced_open_status(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->post('/bugs', [
            'title' => 'User Reported Glitch',
            'description' => 'Steps to reproduce glitch.',
            'project_name' => 'Web App',
            'reported_by' => $user->name,
            'assigned_to' => 'Sneaky Self Assign',
            'category' => 'UI/UX',
            'priority' => 'High',
            'status' => 'Closed',
            'reported_date' => now()->format('Y-m-d'),
        ]);

        $response->assertRedirect('/bugs');
        $this->assertDatabaseHas('bugs', [
            'title' => 'User Reported Glitch',
            'status' => 'Open',
            'assigned_to' => null,
        ]);
    }

    public function test_normal_user_cannot_access_admin_bug_actions_or_users_module(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $bug = Bug::factory()->create(['status' => 'Open']);

        $this->actingAs($user)->get('/bugs/'.$bug->id.'/edit')->assertStatus(403);
        $this->actingAs($user)->put('/bugs/'.$bug->id, ['title' => 'Hacked'])->assertStatus(403);
        $this->actingAs($user)->patch('/bugs/'.$bug->id.'/status', ['status' => 'Closed'])->assertStatus(403);
        $this->actingAs($user)->delete('/bugs/'.$bug->id)->assertStatus(403);
        $this->actingAs($user)->get('/users')->assertStatus(403);
        $this->actingAs($user)->get('/users/create')->assertStatus(403);
    }

    public function test_normal_user_ui_hides_admin_controls(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $bug = Bug::factory()->create(['user_id' => $user->id, 'reported_by' => $user->name, 'title' => 'Sample Bug']);

        $showResponse = $this->actingAs($user)->get("/bugs/{$bug->id}");
        $showResponse->assertStatus(200);
        $showResponse->assertSee('User Portal');
        $showResponse->assertDontSee('Update Status');
        $showResponse->assertSee('Back');
        $showResponse->assertDontSee(route('users.index'));
    }

    public function test_normal_user_only_sees_their_own_bugs(): void
    {
        $user = User::factory()->create(['name' => 'Neha Gupta', 'role' => 'user']);
        $ownBug = Bug::factory()->create(['user_id' => $user->id, 'reported_by' => $user->name, 'title' => 'Neha Bug']);
        $otherBug = Bug::factory()->create(['user_id' => null, 'reported_by' => 'Other Reporter', 'title' => 'Other Bug']);

        $indexResponse = $this->actingAs($user)->get('/bugs');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('My Bugs');
        $indexResponse->assertSee('Neha Bug');
        $indexResponse->assertDontSee('Other Bug');

        $this->actingAs($user)->get("/bugs/{$ownBug->id}")->assertStatus(200);
        $this->actingAs($user)->get("/bugs/{$otherBug->id}")->assertStatus(403);
    }

    public function test_admin_can_view_create_promote_and_delete_users(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/users')
            ->assertStatus(200)
            ->assertSee($admin->email);

        $this->actingAs($admin)->post('/users', [
            'name' => 'New Developer',
            'email' => 'dev@example.com',
            'role' => 'user',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/users');

        $created = User::where('email', 'dev@example.com')->firstOrFail();
        $this->assertEquals('user', $created->role);

        $this->actingAs($admin)->patch("/users/{$created->id}/role", [
            'role' => 'admin',
        ])->assertRedirect('/users');

        $this->assertEquals('admin', $created->fresh()->role);

        $this->actingAs($admin)->delete("/users/{$created->id}")
            ->assertRedirect('/users');

        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_admin_cannot_demote_or_delete_self(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->patch("/users/{$admin->id}/role", [
            'role' => 'user',
        ])->assertRedirect('/users')
            ->assertSessionHas('error');

        $this->assertEquals('admin', $admin->fresh()->role);

        $this->actingAs($admin)->delete("/users/{$admin->id}")
            ->assertRedirect('/users')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
