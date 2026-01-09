<?php

declare(strict_types=1);

namespace App\Modules\Books\Actions;

use App\Jobs\SyncAuthorsLastAddedBookTitleJob;
use App\Models\Book;
use App\Modules\Books\DTOs\CreateBookDto;
use App\Modules\Books\Repositories\BookRepositoryInterface;

final readonly class CreateBookAction
{
    public function __construct(
        private BookRepositoryInterface $bookRepository,
    ) {
    }

    public function execute(CreateBookDto $dto): Book
    {
        $book = $this->bookRepository->createFromDto($dto);
        SyncAuthorsLastAddedBookTitleJob::dispatch($book->uuid);
        return $book;
    }
}
