<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\GeneratesUuid;
use App\Models\Traits\UseUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Ramsey\Uuid\UuidInterface;

/**
 * @property UuidInterface $uuid
 */
class Book extends Model
{
    use HasFactory;
    use GeneratesUuid;
    use UseUuid;

    protected $fillable = [
        'uuid',
        'title'
    ];


    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class);
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
