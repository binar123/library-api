<?php

declare(strict_types=1);

namespace App\Modules\Books\DTOs;

final readonly class CreateBookDto
{
    /**
     * @param array<int, int> $authorIds
     */
    public function __construct(
        public string $title,
        public array $authorIds,
    ) {
    }
}
