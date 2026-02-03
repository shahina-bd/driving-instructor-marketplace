<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_all_users()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->count(3)->create(['role' => 'learner']);
        User::factory()->count(2)->create(['role' => 'instructor']);

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertStatus(200);
        $response->assertViewHas('users');
    }

    public function test_admin_can_filter_users_by_role()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $learner = User::factory()->create(['role' => 'learner', 'email' => 'learner@test.com']);
        $instructor = User::factory()->create(['role' => 'instructor', 'email' => 'instructor@test.com']);

        $response = $this->actingAs($admin)->get(route('admin.users.index', ['role' => 'learner']));

        $response->assertStatus(200);
        $response->assertSee('learner@test.com');
        $response->assertDontSee('instructor@test.com');
    }

    public function test_admin_can_search_users()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['first_name' => 'UniqueName', 'role' => 'learner']);
        User::factory()->create(['first_name' => 'OtherName', 'role' => 'learner']);

        $response = $this->actingAs($admin)->get(route('admin.users.index', ['search' => 'UniqueName']));

        $response->assertStatus(200);
        $response->assertSee('UniqueName');
        $response->assertDontSee('OtherName');
    }

    public function test_admin_can_delete_user()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'learner']);

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $user));

        $response->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_cannot_delete_admin()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $otherAdmin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $otherAdmin));

        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id]);
    }
}
