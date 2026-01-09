<?php

declare(strict_types=1);

namespace App\Modules\Authors\Repositories;

use App\Models\Author;
use App\Modules\Authors\DTOs\CreateAuthorDto;
use App\Modules\Authors\DTOs\ListAuthorsQueryDto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class EloquentAuthorRepository implements AuthorRepositoryInterface
{
    public function paginateWithBooks(ListAuthorsQueryDto $dto): LengthAwarePaginator
    {
        $query = Author::query()
            ->with([
                'books' => function ($q): void {
                    $q->orderBy('title');
                }
            ])
            ->orderBy('last_name')
            ->orderBy('first_name');

        if ($dto->search !== null) {
            $needle = $dto->search;

            $query->whereHas('books', function ($q) use ($needle): void {
                $q->where('title', 'like', '%' . $needle . '%');
            });
        }

        return $query->paginate(
            perPage: $dto->perPage,
            page: $dto->page,
        )->withQueryString();
    }

    public function createFromDto(CreateAuthorDto $dto): Author
    {
        return Author::query()->create([
            'first_name' => $dto->firstName,
            'last_name' => $dto->lastName,
        ]);
    }

    public function existsByFullName(string $firstName, string $lastName): bool
    {
        return Author::query()
            ->where('first_name', $firstName)
            ->where('last_name', $lastName)
            ->exists();
    }


    /**
     * @param array<int,int> $authorIds
     * @param string $bookTitle
     * @return void
     */
    public function setLastAddedBookTitleForAuthors(
        array $authorIds,
        string $bookTitle
    ): void {
        if ($authorIds === []) {
            return;
        }

        Author::query()
            ->whereIn('id', $authorIds)
            ->update(['last_added_book_title' => $bookTitle]);
    }

}
