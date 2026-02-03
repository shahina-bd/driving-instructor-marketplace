<?php

use App\Models\User;
use App\Models\Instructor;
use Illuminate\Foundation\Testing\RefreshDatabase;

test('admin can see pending users', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['is_approved' => false, 'role' => 'learner']);

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertStatus(200);
    $response->assertSee($user->email);
});

test('admin can approve user as instructor', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['is_approved' => false, 'role' => 'learner', 'postcode' => 'SW1', 'transmission' => 'manual', 'details' => 'Bio']);

    $response = $this->actingAs($admin)->post(route('admin.users.approve', $user), [
        'role' => 'instructor',
    ]);

    $response->assertRedirect();

    $user->refresh();
    expect($user->is_approved)->toBe(1);
    expect($user->role)->toBe('instructor');

    $this->assertDatabaseHas('instructors', [
        'user_id' => $user->id,
        'approved' => 1,
    ]);
});

test('admin can approve user as learner', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['is_approved' => false, 'role' => 'learner']);

    $response = $this->actingAs($admin)->post(route('admin.users.approve', $user), [
        'role' => 'learner',
    ]);

    $user->refresh();
    expect($user->is_approved)->toBe(1);
    expect($user->role)->toBe('learner');
});

test('admin can decline user', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['is_approved' => false]);

    $response = $this->actingAs($admin)->delete(route('admin.users.decline', $user));

    $response->assertRedirect();
    $this->assertDatabaseMissing('users', ['id' => $user->id]);
});
