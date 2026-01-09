<?php

declare(strict_types=1);

namespace App\Modules\Authors\Actions;

use App\Modules\Authors\DTOs\ListAuthorsQueryDto;
use App\Modules\Authors\Repositories\AuthorRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class ListAuthorsAction
{
    public function __construct(
        private AuthorRepositoryInterface $authorRepository,
    ) {
    }

    public function execute(ListAuthorsQueryDto $dto): LengthAwarePaginator
    {
        return $this->authorRepository->paginateWithBooks($dto);
    }
}
