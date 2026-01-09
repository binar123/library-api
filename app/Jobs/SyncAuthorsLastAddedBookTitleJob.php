<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Modules\Authors\Actions\SyncAuthorsLastAddedBookTitleAction;
use App\Modules\Authors\DTOs\SyncLastAddedBookTitleDto;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Ramsey\Uuid\UuidInterface;

final class SyncAuthorsLastAddedBookTitleJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public readonly UuidInterface $bookId,
    ) {
    }


    public function handle(SyncAuthorsLastAddedBookTitleAction $action): void
    {
        $action->execute(new SyncLastAddedBookTitleDto(bookId: $this->bookId));
    }
}
