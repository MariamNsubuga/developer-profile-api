<?php

namespace Tests\Feature;

use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase; //db migration

    public function test_can_list_profiles()
    {
        Profile::factory()->count(3)->create();

        $response = $this->getJson('/api/profiles');

        $response->assertStatus(200)
                ->assertJsonCount(3, 'data');
    }

    public function test_can_create_profile()
    {
        $profileData = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'location' => 'Test City',
            'skills' => ['PHP', 'Laravel'],
            'experience_years' => 3,
            'hourly_rate' => 50.00
        ];

        $response = $this->postJson('/api/profiles', $profileData);

        $response->assertStatus(201)
                ->assertJsonFragment(['name' => 'Test User']);
    }
}