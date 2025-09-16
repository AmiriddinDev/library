<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Filter\BookList;
use App\Http\Requests\BookRequest;
use App\Http\Resources\Api\BookResource;
use App\Http\Resources\Api\BookStatResource;
use App\Models\Books;
use App\Models\Rent;

class BookController extends Controller
{
    public function index(BookList $bookList)
    {
        $books = $bookList->applyFilter()->paginate(20);
        return BookResource::collection($books);
    }

    public function show($id)
    {
        return new BookResource(Books::findOrFail($id));
    }

    public function store(BookRequest $request)
    {
        $books = Books::create($request->validated());
        return new BookResource($books);
    }

    public function update(BookRequest $request, $id)
    {
        $books = Books::findOrFail($id);
        $books->update($request->validated());

        return new BookResource($books);
    }

    public function statistics()
    {
        $stats = Rent::whereNotNull('return_date')
            ->selectRaw('book_id, COUNT(*) as read_count')
            ->with('book.author')
            ->groupBy('book_id')
            ->get();

        return BookStatResource::collection($stats);
    }

    public function destroy($id)
    {
        $author = Books::findOrFail($id);
        $author->delete();

        return response()->json(['message' => 'Author deleted successfully.']);
    }
}
