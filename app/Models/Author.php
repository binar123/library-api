<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\GeneratesUuid;
use App\Models\Traits\UseUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Author extends Model
{
    use HasFactory;
    use GeneratesUuid;
    use UseUuid;

    protected $fillable = [
        'uuid',
        'first_name',
        'last_name',
        'last_added_book_title',
    ];

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class);
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
