<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Filter\AuthorList;
use App\Http\Requests\AuthorRequest;
use App\Http\Resources\Api\AuthorResource;
use App\Models\Author;

class AuthorController extends Controller
{
    public function index(AuthorList $authorList)
    {
        $authors = $authorList->applyFilter()->paginate(20);
        return AuthorResource::collection($authors);
    }

    public function show($id)
    {
        return new AuthorResource(Author::findOrFail($id));
    }

    public function store(AuthorRequest $request)
    {
        $author = Author::create($request->validated());
        return new AuthorResource($author);
    }

    public function update(AuthorRequest $request, $id)
    {
        $author = Author::findOrFail($id);
        $author->update($request->validated());

        return new AuthorResource($author);
    }

    public function destroy($id)
    {
        $author = Author::findOrFail($id);
        $author->delete();

        return response()->json(['message' => 'Author deleted successfully.']);
    }
}
