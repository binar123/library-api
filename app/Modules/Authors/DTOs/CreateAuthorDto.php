<?php

declare(strict_types=1);

namespace App\Modules\Authors\DTOs;

final readonly class CreateAuthorDto
{
    public function __construct(
        public string $firstName,
        public string $lastName,
    ) {
    }
}
