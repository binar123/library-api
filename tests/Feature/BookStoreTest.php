<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\SyncAuthorsLastAddedBookTitleJob;
use App\Models\Author;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

final class BookStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_books_requires_auth(): void
    {
        $author = Author::factory()->create();

        $response = $this->postJson('/api/books', [
            'title' => 'Unauth book',
            'author_uuids' => [(string)$author->uuid],
        ]);

        $response->assertStatus(401);
    }

    public function test_post_books_creates_book_and_dispatches_job(): void
    {
        \Bus::fake();

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $author = Author::factory()->create();

        $response = $this->postJson('/api/books', [
            'title' => 'Test book',
            'author_ids' => [(string)$author->uuid],
        ]);

        $response->assertCreated();

        $bookUuid = $response->json('data.uuid');
        $this->assertNotEmpty($bookUuid);

        $this->assertDatabaseHas('books', [
            'uuid' => $bookUuid,
            'title' => 'Test book',
        ]);

        \Bus::assertDispatched(
            SyncAuthorsLastAddedBookTitleJob::class,
            function (SyncAuthorsLastAddedBookTitleJob $job) use ($bookUuid): bool {
                return $job->bookId->toString() === $bookUuid;
            }
        );
    }
}
