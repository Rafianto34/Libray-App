<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthorTest extends TestCase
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

    public function test_can_list_authors()
    {
        Author::factory()->count(5)->create();

         $response = $this->withHeaders(['Authorization' => "Bearer $this->token"])
                          ->getJson('/api/authors');

        $response->assertStatus(200)
                 ->assertJsonCount(5, 'data.data');
    }

    public function test_can_create_author()
    {
        $response = $this->withHeaders(['Authorization' => "Bearer $this->token"])
                         ->postJson('/api/authors', [
                             'name' => 'John Doe',
                             'bio' => 'A test bio'
                         ]);

        $response->assertStatus(201)
                 ->assertJsonStructure(['data' => ['id', 'name', 'bio']]);
        
        $this->assertDatabaseHas('authors', ['name' => 'John Doe']);
    }

    public function test_can_update_author()
    {
        $author = Author::factory()->create();

        $response = $this->withHeaders(['Authorization' => "Bearer $this->token"])
                         ->putJson("/api/authors/{$author->id}", [
                             'name' => 'Updated Name'
                         ]);

        $response->assertStatus(200)
                 ->assertJsonPath('data.name', 'Updated Name');
    }

    public function test_can_delete_author()
    {
        $author = Author::factory()->create();

        $response = $this->withHeaders(['Authorization' => "Bearer $this->token"])
                         ->deleteJson("/api/authors/{$author->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('authors', ['id' => $author->id]);
    }
}
