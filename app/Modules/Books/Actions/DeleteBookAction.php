<?php

declare(strict_types=1);

namespace App\Modules\Books\Actions;

use App\Models\Book;
use App\Modules\Books\Repositories\BookRepositoryInterface;

final class DeleteBookAction
{
    public function __construct(private readonly BookRepositoryInterface $bookRepository)
    {
    }

    public function execute(Book $book): void
    {
        $this->bookRepository->delete($book);
    }
}
