<?php

declare(strict_types=1);

namespace App\Modules\Books\Repositories;

use App\Models\Book;
use App\Modules\Books\DTOs\BookAuthorsSnapshotDto;
use App\Modules\Books\DTOs\CreateBookDto;
use App\Modules\Books\DTOs\UpdateBookDto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Ramsey\Uuid\UuidInterface;

interface BookRepositoryInterface
{
    public function paginateWithAuthors(int $perPage, int $page = 1): LengthAwarePaginator;

    public function findWithAuthorsOrFail(string $uuid): Book;

    public function createFromDto(CreateBookDto $dto): Book;

    public function updateFromDto(Book $book, UpdateBookDto $dto): Book;

    public function delete(Book $book): void;

    public function getAuthorsSnapshotForBookUuid(UuidInterface $bookId): ?BookAuthorsSnapshotDto;
}
