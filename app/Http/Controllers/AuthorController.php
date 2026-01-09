<?php

namespace App\Http\Controllers;

use App\Http\Requests\Authors\ListAuthorsRequest;
use App\Http\Resources\AuthorResource;
use App\Models\Author;
use App\Modules\Authors\Actions\ListAuthorsAction;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AuthorController extends Controller
{
    public function index(ListAuthorsRequest $request, ListAuthorsAction $action): AnonymousResourceCollection
    {
        return AuthorResource::collection(
            $action->execute($request->toDto())
        );
    }

    public function show(Author $author): AuthorResource
    {
        return new AuthorResource($author->load('books'));
    }
}
