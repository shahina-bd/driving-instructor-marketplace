<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Instructor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchFunctionalityTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_search_instructors_by_postcode()
    {
        $user = User::factory()->create();
        Instructor::create([
            'user_id' => $user->id,
            'postcode' => 'SW1A 1AA',
            'transmission' => 'automatic',
            'approved' => true
        ]);

        $response = $this->get(route('search', ['postcode' => 'SW1A']));

        $response->assertStatus(200);
        $response->assertSee('SW1A 1AA');
    }

    public function test_can_search_instructors_by_transmission_automatic()
    {
        $user1 = User::factory()->create(['name' => 'AutoInstructor']);
        Instructor::create([
            'user_id' => $user1->id,
            'postcode' => '12345',
            'transmission' => 'automatic',
            'approved' => true
        ]);

        $user2 = User::factory()->create(['name' => 'ManualInstructor']);
        Instructor::create([
            'user_id' => $user2->id,
            'postcode' => '12345',
            'transmission' => 'manual',
            'approved' => true
        ]);

        $response = $this->get(route('search', ['transmission' => 'automatic']));

        $response->assertStatus(200);
        $response->assertSee('AutoInstructor');
        $response->assertDontSee('ManualInstructor');
    }

    public function test_search_automatic_includes_both_transmission()
    {
        $user1 = User::factory()->create(['name' => 'BothInstructor']);
        Instructor::create([
            'user_id' => $user1->id,
            'postcode' => '12345',
            'transmission' => 'both',
            'approved' => true
        ]);

        $response = $this->get(route('search', ['transmission' => 'automatic']));

        $response->assertStatus(200);
        $response->assertSee('BothInstructor');
    }
}
