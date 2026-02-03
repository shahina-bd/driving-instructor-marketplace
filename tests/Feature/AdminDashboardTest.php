<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Instructor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_dashboard_and_applications()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'learner', 'status' => 'pending']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee($user->email);
        $response->assertSee('Pending');
    }

    public function test_admin_can_view_application_details()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'learner', 'status' => 'pending', 'first_name' => 'John', 'last_name' => 'Doe']);

        $response = $this->actingAs($admin)->get(route('admin.users.show', $user));

        $response->assertStatus(200);
        $response->assertSee('John Doe');
        $response->assertSee('Pending');
    }

    public function test_admin_can_approve_application()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'learner', 'status' => 'pending']);

        $response = $this->actingAs($admin)->post(route('admin.users.approve', $user));

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'instructor',
            'status' => 'approved',
            'is_approved' => 1,
        ]);
        $this->assertDatabaseHas('instructors', [
            'user_id' => $user->id,
            'approved' => 1,
        ]);
    }

    public function test_admin_can_reject_application()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'learner', 'status' => 'pending']);

        $response = $this->actingAs($admin)->post(route('admin.users.decline', $user));

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'status' => 'rejected',
            'is_approved' => 0,
        ]);
    }

    public function test_admin_can_request_more_info()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'learner', 'status' => 'pending']);

        $response = $this->actingAs($admin)->post(route('admin.users.request_info', $user));

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'status' => 'more_info_requested',
            'is_approved' => 0,
        ]);
    }
}
