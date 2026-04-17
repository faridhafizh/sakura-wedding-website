<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Rsvp;

class RsvpTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_submit_rsvp()
    {
        $response = $this->postJson('/rsvp', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'attending' => 'yes',
            'guests' => 1,
            'message' => 'Can not wait!'
        ], [
            'X-Requested-With' => 'XMLHttpRequest',
            'Accept' => 'application/json'
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('rsvps', [
            'email' => 'jane@example.com',
        ]);
    }
}
