<?php

declare(strict_types=1);

namespace App\Modules\Books\DTOs;

final readonly class ListBooksQueryDto
{
    public function __construct(
        public int $perPage,
        public int $page,
    ) {
    }
}
