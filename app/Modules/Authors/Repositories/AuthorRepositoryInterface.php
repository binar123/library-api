<?php

declare(strict_types=1);

namespace App\Modules\Authors\Repositories;

use App\Models\Author;
use App\Modules\Authors\DTOs\CreateAuthorDto;
use App\Modules\Authors\DTOs\ListAuthorsQueryDto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface AuthorRepositoryInterface
{
    public function createFromDto(CreateAuthorDto $dto): Author;

    public function existsByFullName(string $firstName, string $lastName): bool;

    public function paginateWithBooks(ListAuthorsQueryDto $dto): LengthAwarePaginator;

    /**
     * @param array<int,int> $authorIds
     * @param string $bookTitle
     * @return void
     */
    public function setLastAddedBookTitleForAuthors(array $authorIds, string $bookTitle): void;

}
