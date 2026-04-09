<?php

namespace Tests\Feature;

use App\Models\Publisher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublisherTest extends TestCase
{
    use RefreshDatabase;

    private $user;
    private $token;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->token = auth('api')->login($this->user);
    }

    public function test_can_list_publishers()
    {
        Publisher::factory()->count(3)->create();

        $response = $this->withHeaders(['Authorization' => "Bearer $this->token"])
                         ->getJson('/api/publishers');

        $response->assertStatus(200)
                 ->assertJsonCount(3, 'data.data');
    }

    public function test_can_create_publisher()
    {
        $response = $this->withHeaders(['Authorization' => "Bearer $this->token"])
                         ->postJson('/api/publishers', [
                             'name' => 'Elite Publishing',
                             'address' => '123 Avenue'
                         ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('publishers', ['name' => 'Elite Publishing']);
    }

    public function test_can_view_publisher_profile()
    {
        $publisher = Publisher::factory()->create();
        
        $response = $this->withHeaders(['Authorization' => "Bearer $this->token"])
                         ->getJson("/api/publishers/{$publisher->id}");

        $response->assertStatus(200)
                 ->assertJsonPath('data.name', $publisher->name);
    }
}
