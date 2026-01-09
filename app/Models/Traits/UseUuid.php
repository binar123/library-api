<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidInterface;

trait UseUuid
{
    public function uuid(): Attribute
    {
        return Attribute::make(
            get: fn(?string $value): ?UuidInterface => $value ? Uuid::fromString($value) : null,
            set: fn(UuidInterface|string $value) => (string)$value,
        );
    }
}
