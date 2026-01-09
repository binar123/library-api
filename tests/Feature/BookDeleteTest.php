<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

final class BookDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_delete_books_requires_auth(): void
    {
        $author = Author::factory()->create();
        $book = Book::factory()->create();
        $response = $this->deleteJson('/api/books/' . (string)$book->uuid);

        $response->assertStatus(401);
    }

    public function test_delete_books_deletes_book_by_uuid(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $book = Book::factory()->create();

        $response = $this->deleteJson('/api/books/' . (string)$book->uuid);

        $response->assertNoContent();

        $this->assertDatabaseMissing('books', [
            'uuid' => (string)$book->uuid,
        ]);
    }
}
