<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Filter\RentList;
use App\Http\Requests\RentRequest;
use App\Http\Requests\RentStopRequest;
use App\Http\Resources\Api\RentResource;
use App\Models\Books;
use App\Models\Rent;

class RentController extends Controller
{
    public function index(RentList $rentList)
    {
        $rents = $rentList->applyFilter()->paginate(20);
        return RentResource::collection($rents);
    }

    public function show($book_id)
    {
        $rent = Rent::where('book_id', $book_id)->firstOrFail();
        return new RentResource($rent);
    }

    public function store(RentRequest $request)
    {
        $rents = Rent::create($request->validated());
        return new RentResource($rents);
    }

    public function update(RentRequest $request, $id)
    {
        $rents = Rent::findOrFail($id);
        $rents->update($request->validated());

        return new RentResource($rents);
    }

    public function returnRent(RentStopRequest $request, $id)
    {
        $rent = Rent::findOrFail($id);
        $rent->update($request->validated());

        return new RentResource($rent);
    }

    public function returnNotRent(RentList $rentList)
    {
        $rents = $rentList->applyFilter()
            ->where('status', 2000)
            ->paginate(20);
        return RentResource::collection($rents);
    }

    public function currentRentedCount()
    {
        $count = Rent::whereNull('return_date')->count();

        return response()->json([
            'current_rented_books' => $count
        ]);
    }

    public function destroy($id)
    {
        $author = Rent::findOrFail($id);
        $author->delete();

        return response()->json(['message' => 'Author deleted successfully.']);
    }
}
