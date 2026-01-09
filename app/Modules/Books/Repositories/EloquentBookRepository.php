<?php

declare(strict_types=1);

namespace App\Modules\Books\Repositories;

use App\Models\Author;
use App\Models\Book;
use App\Modules\Books\DTOs\BookAuthorsSnapshotDto;
use App\Modules\Books\DTOs\CreateBookDto;
use App\Modules\Books\DTOs\UpdateBookDto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\UuidInterface;

final class EloquentBookRepository implements BookRepositoryInterface
{
    public function paginateWithAuthors(int $perPage, int $page = 1): LengthAwarePaginator
    {
        return Book::query()
            ->with('authors')
            ->orderByDesc('id')
            ->paginate(
                perPage: $perPage,
                page: $page,
            )
            ->withQueryString();
    }

    public function findWithAuthorsOrFail(string $uuid): Book
    {
        return Book::query()
            ->with('authors')
            ->where('uuid', $uuid)
            ->firstOrFail();
    }

    public function createFromDto(CreateBookDto $dto): Book
    {
        return DB::transaction(function () use ($dto): Book {
            /** @var Book $book */
            $book = Book::query()->create([
                'title' => $dto->title,
            ]);

            $authorIds = Author::query()
                ->whereIn('uuid', $dto->authorIds)
                ->pluck('id')
                ->all();

            $book->authors()->sync($authorIds);

            return $book->load(['authors']);
        });
    }

    public function updateFromDto(Book $book, UpdateBookDto $dto): Book
    {
        return DB::transaction(function () use ($book, $dto): Book {
            if ($dto->title !== null) {
                $book->title = $dto->title;
            }

            $book->save();

            if ($dto->authorIds !== null) {
                $authorIds = Author::query()
                    ->whereIn('uuid', $dto->authorIds)
                    ->pluck('id')
                    ->all();

                $book->authors()->sync($authorIds);
            }

            return $book->load(['authors']);
        });
    }

    public function delete(Book $book): void
    {
        DB::transaction(function () use ($book): void {
            $book->authors()->detach();
            $book->delete();
        });
    }

    public function getAuthorsSnapshotForBookUuid(UuidInterface $bookId): ?BookAuthorsSnapshotDto
    {
        /** @var Book|null $book */
        $book = Book::query()
            ->select(['id', 'title'])
            ->where('uuid', $bookId)
            ->first();

        if ($book === null) {
            return null;
        }

        $authorIds = $book->authors()
            ->select('authors.id')
            ->pluck('authors.id')
            ->all();

        return new BookAuthorsSnapshotDto(
            bookTitle: (string)$book->title,
            authorIds: $authorIds,
        );
    }
}
