<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookTest extends TestCase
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

    public function test_can_list_books_with_filters()
    {
        $author1 = Author::factory()->create(['name' => 'Author A']);
        $author2 = Author::factory()->create(['name' => 'Author B']);
        $publisher = Publisher::factory()->create();

        Book::factory()->create(['author_id' => $author1->id, 'publisher_id' => $publisher->id, 'title' => 'Book A']);
        Book::factory()->create(['author_id' => $author2->id, 'publisher_id' => $publisher->id, 'title' => 'Book B']);

        // Test Filter by Author
        $response = $this->withHeaders(['Authorization' => "Bearer $this->token"])
                         ->getJson("/api/books?author_id={$author1->id}");

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data.data')
                 ->assertJsonPath('data.data.0.title', 'Book A');

        // Test Search (should respect nesting fix)
        $response = $this->withHeaders(['Authorization' => "Bearer $this->token"])
                         ->getJson("/api/books?search=Book B&author_id={$author1->id}");

        $response->assertStatus(200)
                 ->assertJsonCount(0, 'data.data'); // Book B exists but Author A filter should block it
    }

    public function test_can_create_book()
    {
        $author = Author::factory()->create();
        $publisher = Publisher::factory()->create();

        $response = $this->withHeaders(['Authorization' => "Bearer $this->token"])
                         ->postJson('/api/books', [
                             'title' => 'The Test Suite',
                             'genre' => 'Technical',
                             'author_id' => $author->id,
                             'publisher_id' => $publisher->id,
                             'published_year' => 2026
                         ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('books', ['title' => 'The Test Suite']);
    }
}
