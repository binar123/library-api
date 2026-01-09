<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Modules\Authors\Actions\CreateAuthorAction;
use App\Modules\Authors\DTOs\CreateAuthorDto;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;

final class CreateAuthorCommand extends Command
{
    protected $signature = 'authors:create';
    protected $description = 'Interactively create a new author';

    public function handle(CreateAuthorAction $action): int
    {
        $firstName = (string)$this->ask('First name');
        $lastName = (string)$this->ask('Last name');

        try {
            $author = $action->execute(
                new CreateAuthorDto(
                    firstName: $firstName,
                    lastName: $lastName,
                )
            );
        } catch (ValidationException $e) {
            $messages = $e->errors();
            $this->error($messages['name'][0] ?? 'Validation error.');

            return self::FAILURE;
        }

        $this->info("Author created: {$author->first_name} {$author->last_name} (uuid: {$author->uuid})");

        return self::SUCCESS;
    }
}
