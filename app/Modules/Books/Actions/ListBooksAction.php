<?php

declare(strict_types=1);

namespace App\Modules\Books\Actions;

use App\Modules\Books\DTOs\ListBooksQueryDto;
use App\Modules\Books\Repositories\BookRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class ListBooksAction
{
    public function __construct(private BookRepositoryInterface $bookRepository)
    {
    }

    public function execute(ListBooksQueryDto $dto): LengthAwarePaginator
    {
        return $this->bookRepository->paginateWithAuthors($dto->perPage, $dto->page);
    }
}
