<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

final class SanctumIssueTokenCommand extends Command
{
    protected $signature = 'sanctum:issue-token
        {--email= : User email (will be created if not exists)}
        {--name=cli : Token name}
        {--abilities=* : Token abilities (optional), e.g. --abilities=books:create}';

    protected $description = 'Create (or find) a user and issue a Sanctum personal access token';

    public function handle(): int
    {
        $email = (string)($this->option('email') ?: $this->ask('Email'));
        $tokenName = (string)($this->option('name') ?: 'cli');

        $user = User::query()->where('email', $email)->first();

        if ($user === null) {
            $name = (string)$this->ask('User name', 'API User');
            $password = (string)$this->secret('Password (leave empty to auto-generate)');

            if (trim($password) === '') {
                $password = bin2hex(random_bytes(10));
                $this->warn("Generated password: {$password}");
            }

            /** @var User $user */
            $user = User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
            ]);
        }

        /** @var array<int, string> $abilities */
        $abilities = $this->option('abilities') ?? [];
        $abilities = array_values(array_filter(array_map('strval', $abilities), static fn(string $v): bool => $v !== '')
        );

        $token = $user->createToken($tokenName, $abilities);

        $this->info('User: ' . $user->email);
        $this->info('Token: ' . $token->plainTextToken);

        return self::SUCCESS;
    }
}
