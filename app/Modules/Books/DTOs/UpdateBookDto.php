<?php

declare(strict_types=1);

namespace App\Modules\Books\DTOs;

final readonly class UpdateBookDto
{
    /**
     * @param array<int, int>|null $authorIds
     */
    public function __construct(
        public ?string $title,
        public ?array $authorIds,
    ) {
    }
}
