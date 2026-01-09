<?php

declare(strict_types=1);

namespace App\Modules\Authors\DTOs;

use Ramsey\Uuid\UuidInterface;

final readonly class SyncLastAddedBookTitleDto
{
    public function __construct(
        public UuidInterface $bookId,
    ) {
    }
}
