<?php

declare(strict_types=1);

namespace App\Modules\Authors\DTOs;

final readonly class ListAuthorsQueryDto
{
    public function __construct(
        public int $page,
        public int $perPage,
        public ?string $search,
    ) {
    }
}
