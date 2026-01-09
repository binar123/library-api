<?php

namespace App\Providers;

use App\Modules\Authors\Repositories\AuthorRepositoryInterface;
use App\Modules\Authors\Repositories\EloquentAuthorRepository;
use App\Modules\Books\Repositories\BookRepositoryInterface;
use App\Modules\Books\Repositories\EloquentBookRepository;
use Illuminate\Support\ServiceProvider;

class InterfaceServiceProvider extends ServiceProvider
{

    /**
     * @var array<string, string>
     */
    public array $bindings = [
        AuthorRepositoryInterface::class => EloquentAuthorRepository::class,
        BookRepositoryInterface::class => EloquentBookRepository::class,
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
