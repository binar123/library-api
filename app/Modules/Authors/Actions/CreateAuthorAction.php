<?php

declare(strict_types=1);

namespace App\Modules\Authors\Actions;

use App\Models\Author;
use App\Modules\Authors\DTOs\CreateAuthorDto;
use App\Modules\Authors\Repositories\AuthorRepositoryInterface;
use Illuminate\Validation\ValidationException;

final readonly class CreateAuthorAction
{
    public function __construct(
        private AuthorRepositoryInterface $authorRepository,
    ) {
    }

    public function execute(CreateAuthorDto $dto): Author
    {
        $firstName = trim($dto->firstName);
        $lastName = trim($dto->lastName);

        if ($firstName === '' || $lastName === '') {
            throw ValidationException::withMessages([
                'name' => 'First name and last name are required.',
            ]);
        }

        if ($this->authorRepository->existsByFullName($firstName, $lastName)) {
            throw ValidationException::withMessages([
                'name' => 'Author with the same name already exists.',
            ]);
        }

        return $this->authorRepository->createFromDto(
            new CreateAuthorDto(firstName: $firstName, lastName: $lastName)
        );
    }
}
