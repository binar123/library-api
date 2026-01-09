<?php

declare(strict_types=1);

namespace App\Modules\Books\DTOs;

final readonly class BookAuthorsSnapshotDto
{
    /**
     * @param array<int, int> $authorIds
     */
    public function __construct(
        public string $bookTitle,
        public array $authorIds,
    ) {
    }
}
