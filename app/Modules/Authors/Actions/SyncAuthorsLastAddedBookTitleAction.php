<?php

declare(strict_types=1);

namespace App\Modules\Authors\Actions;

use App\Modules\Authors\DTOs\SyncLastAddedBookTitleDto;
use App\Modules\Authors\Repositories\AuthorRepositoryInterface;
use App\Modules\Books\Repositories\BookRepositoryInterface;

final readonly class SyncAuthorsLastAddedBookTitleAction
{
    public function __construct(
        private AuthorRepositoryInterface $authorRepository,
        private readonly BookRepositoryInterface $bookRepository,
    ) {
    }

    public function execute(SyncLastAddedBookTitleDto $dto): void
    {
        $snapshot = $this->bookRepository->getAuthorsSnapshotForBookUuid($dto->bookId);
        if ($snapshot === null) {
            return;
        }

        $this->authorRepository->setLastAddedBookTitleForAuthors(
            authorIds: $snapshot->authorIds,
            bookTitle: $snapshot->bookTitle,
        );
    }
}
