<?php

declare(strict_types=1);

namespace App\Modules\Books\Actions;

use App\Models\Book;
use App\Modules\Books\DTOs\UpdateBookDto;
use App\Modules\Books\Repositories\BookRepositoryInterface;

final class UpdateBookAction
{
    public function __construct(
        private readonly BookRepositoryInterface $bookRepository,
    ) {
    }

    public function execute(Book $book, UpdateBookDto $dto): Book
    {
        return $this->bookRepository->updateFromDto($book, $dto);
    }
}
