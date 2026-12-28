<?php

namespace Tests\Feature;

use App\Models\Bug;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BugManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->admin()->create();
    }

    public function test_guest_cannot_access_bug_management(): void
    {
        $response = $this->get('/bugs');
        $response->assertRedirect('/login');

        $response = $this->get('/bugs/create');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_bugs_listing(): void
    {
        Bug::factory()->create(['title' => 'Sample Bug One']);
        Bug::factory()->create(['title' => 'Sample Bug Two']);

        $response = $this->actingAs($this->user)->get('/bugs');

        $response->assertStatus(200);
        $response->assertSee('Sample Bug One');
        $response->assertSee('Sample Bug Two');
    }

    public function test_user_can_filter_bugs_by_search_term(): void
    {
        Bug::factory()->create(['title' => 'Unique Payment Failure']);
        Bug::factory()->create(['title' => 'Normal Layout Bug']);

        $response = $this->actingAs($this->user)->get('/bugs?search=Payment');

        $response->assertStatus(200);
        $response->assertSee('Unique Payment Failure');
        $response->assertDontSee('Normal Layout Bug');
    }

    public function test_user_can_filter_bugs_by_status_and_priority(): void
    {
        Bug::factory()->create(['title' => 'Open Critical Issue', 'status' => 'Open', 'priority' => 'Critical']);
        Bug::factory()->create(['title' => 'Resolved Low Issue', 'status' => 'Resolved', 'priority' => 'Low']);

        $response = $this->actingAs($this->user)->get('/bugs?status=Open&priority=Critical');

        $response->assertStatus(200);
        $response->assertSee('Open Critical Issue');
        $response->assertDontSee('Resolved Low Issue');
    }

    public function test_user_can_view_create_bug_form(): void
    {
        $response = $this->actingAs($this->user)->get('/bugs/create');

        $response->assertStatus(200);
        $response->assertSee('Report New Bug');
        $response->assertSee('Save Bug');
    }

    public function test_user_can_create_a_new_bug_with_screenshot(): void
    {
        Storage::fake('public');

        $pngContent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $screenshot = UploadedFile::fake()->createWithContent('test_screenshot.png', $pngContent);

        $data = [
            'title' => 'Database connection timeout on query',
            'description' => 'Detailed reproduction steps for database timeout error.',
            'project_name' => 'Hospital ERP',
            'reported_by' => 'Ravi Kumar',
            'assigned_to' => 'Priya Patel',
            'category' => 'Database',
            'priority' => 'High',
            'status' => 'Open',
            'reported_date' => now()->format('Y-m-d'),
            'expected_resolution_date' => now()->addDays(5)->format('Y-m-d'),
            'screenshot' => $screenshot,
        ];

        $response = $this->actingAs($this->user)->post('/bugs', $data);

        $response->assertRedirect('/bugs');
        $response->assertSessionHas('success', 'Bug reported successfully.');

        $this->assertDatabaseHas('bugs', [
            'title' => 'Database connection timeout on query',
            'project_name' => 'Hospital ERP',
        ]);

        $createdBug = Bug::where('title', 'Database connection timeout on query')->first();
        $this->assertNotNull($createdBug->screenshot);
        Storage::disk('public')->assertExists($createdBug->screenshot);
    }

    public function test_bug_validation_fails_with_invalid_data(): void
    {
        $response = $this->actingAs($this->user)->post('/bugs', [
            'title' => '',
            'description' => '',
            'priority' => 'InvalidPriority',
        ]);

        $response->assertSessionHasErrors(['title', 'description', 'project_name', 'reported_by', 'category', 'priority', 'status', 'reported_date']);
    }

    public function test_user_can_view_single_bug_details(): void
    {
        $bug = Bug::factory()->create([
            'title' => 'Navigation Bar Overflow',
            'description' => 'Long menu items cause layout wrap on tablet resolution.',
        ]);

        $response = $this->actingAs($this->user)->get("/bugs/{$bug->id}");

        $response->assertStatus(200);
        $response->assertSee('Navigation Bar Overflow');
        $response->assertSee('Long menu items cause layout wrap');
    }

    public function test_user_can_update_bug_information(): void
    {
        $bug = Bug::factory()->create([
            'title' => 'Initial Title',
            'priority' => 'Low',
        ]);

        $response = $this->actingAs($this->user)->put("/bugs/{$bug->id}", [
            'title' => 'Updated Title',
            'description' => $bug->description,
            'project_name' => $bug->project_name,
            'reported_by' => $bug->reported_by,
            'assigned_to' => 'New Developer',
            'category' => $bug->category,
            'priority' => 'Critical',
            'status' => 'In Progress',
            'reported_date' => $bug->reported_date->format('Y-m-d'),
        ]);

        $response->assertRedirect("/bugs/{$bug->id}");
        $response->assertSessionHas('success', 'Bug updated successfully.');

        $this->assertDatabaseHas('bugs', [
            'id' => $bug->id,
            'title' => 'Updated Title',
            'priority' => 'Critical',
            'status' => 'In Progress',
            'assigned_to' => 'New Developer',
        ]);
    }

    public function test_user_can_quick_update_bug_status(): void
    {
        $bug = Bug::factory()->create(['status' => 'Open']);

        $response = $this->actingAs($this->user)->patch("/bugs/{$bug->id}/status", [
            'status' => 'Resolved',
        ]);

        $response->assertRedirect("/bugs/{$bug->id}");
        $this->assertDatabaseHas('bugs', [
            'id' => $bug->id,
            'status' => 'Resolved',
        ]);
    }

    public function test_user_can_delete_a_bug(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->createWithContent('delete_me.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
        $path = $file->store('screenshots', 'public');

        $bug = Bug::factory()->create(['screenshot' => $path]);

        $response = $this->actingAs($this->user)->delete("/bugs/{$bug->id}");

        $response->assertRedirect('/bugs');
        $response->assertSessionHas('success', 'Bug deleted successfully.');

        $this->assertDatabaseMissing('bugs', ['id' => $bug->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_user_can_search_bug_by_id(): void
    {
        $target = Bug::factory()->create(['title' => 'Target Bug By ID']);
        Bug::factory()->create(['title' => 'Other Bug']);

        $response = $this->actingAs($this->user)->get("/bugs?search={$target->id}");

        $response->assertStatus(200);
        $response->assertSee('Target Bug By ID');
        $response->assertDontSee('Other Bug');
    }

    public function test_expected_resolution_date_earlier_than_reported_date_fails_validation(): void
    {
        $response = $this->actingAs($this->user)->post('/bugs', [
            'title' => 'Date Order Bug',
            'description' => 'Testing invalid resolution date.',
            'project_name' => 'Web App',
            'reported_by' => 'Ravi Singh',
            'category' => 'Backend',
            'priority' => 'Medium',
            'status' => 'Open',
            'reported_date' => '2026-10-15',
            'expected_resolution_date' => '2026-10-10',
        ]);

        $response->assertSessionHasErrors(['expected_resolution_date']);
    }

    public function test_invalid_screenshot_file_type_fails_validation(): void
    {
        Storage::fake('public');

        $invalidFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->actingAs($this->user)->post('/bugs', [
            'title' => 'PDF Upload Test',
            'description' => 'Should reject PDF files.',
            'project_name' => 'Web App',
            'reported_by' => 'Ravi Singh',
            'category' => 'Backend',
            'priority' => 'Medium',
            'status' => 'Open',
            'reported_date' => now()->format('Y-m-d'),
            'screenshot' => $invalidFile,
        ]);

        $response->assertSessionHasErrors(['screenshot']);
    }

    public function test_bug_listing_paginates_ten_bugs_per_page(): void
    {
        Bug::factory()->count(12)->create();

        $response = $this->actingAs($this->user)->get('/bugs');

        $response->assertStatus(200);
        $response->assertSee('Pagination (10 bugs per page)');
        $response->assertSee('Showing 10 of 12 bugs');
    }

    public function test_show_page_displays_report_action_buttons(): void
    {
        $bug = Bug::factory()->create(['title' => 'Login page error']);

        $response = $this->actingAs($this->user)->get("/bugs/{$bug->id}");

        $response->assertStatus(200);
        $response->assertSee("Bug #{$bug->id} - Login page error");
        $response->assertSee('Update Status');
        $response->assertSee('Edit');
        $response->assertSee('Back');
    }
}
