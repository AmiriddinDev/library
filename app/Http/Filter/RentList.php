<?php
namespace App\Http\Filter;

use App\Models\Rent;
use Illuminate\Http\Request;

class RentList
{
    protected $request;
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function applyFilter()
    {
        $query = Rent::query()->orderBy('created_at', 'desc');

        if ($this->request->filled('book_id')) {
            $query->where('book_id', '%' . $this->request->book_id . '%');
        }

        if ($this->request->filled('status')) {
            $query->where('status', '%' . $this->request->status . '%');
        }

        if ($this->request->filled('start_date')) {
            $query->where('start_date', '%' . $this->request->start_date . '%');
        }

        if ($this->request->filled('end_date')) {
            $query->where('end_date', '%' . $this->request->end_date . '%');
        }

        return $query;
    }
}
