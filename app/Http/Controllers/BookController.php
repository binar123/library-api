<?php

namespace App\Http\Controllers;

use App\Http\Requests\Books\ListBookRequest;
use App\Http\Requests\Books\StoreBookRequest;
use App\Http\Requests\Books\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Modules\Books\Actions\CreateBookAction;
use App\Modules\Books\Actions\DeleteBookAction;
use App\Modules\Books\Actions\ListBooksAction;
use App\Modules\Books\Actions\UpdateBookAction;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;


class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(
        ListBookRequest $request,
        ListBooksAction $action
    ): AnonymousResourceCollection {
        return BookResource::collection(
            $action->execute($request->toDto())
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        StoreBookRequest $request,
        CreateBookAction $action
    ): BookResource {
        $created = $action->execute($request->toDto());

        return new BookResource($created);
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book): BookResource
    {
        return new BookResource($book->load('authors'));
    }

    public function update(
        Book $book,
        UpdateBookRequest $request,
        UpdateBookAction $action
    ): BookResource {
        $updated = $action->execute($book, $request->toDto());

        return new BookResource($updated);
    }

    public function destroy(
        Book $book,
        DeleteBookAction $action
    ): Response {
        $action->execute($book);

        return response()->noContent();
    }
}
