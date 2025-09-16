<?php
namespace App\Http\Filter;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorList
{
    protected $request;
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function applyFilter()
    {
        $query = Author::query()->orderBy('created_at', 'desc');

        if ($this->request->filled('first_name')) {
            $query->where('first_name', 'like', '%' . $this->request->first_name . '%');
        }

        if ($this->request->filled('last_name')) {
            $query->where('last_name', 'like', '%' . $this->request->last_name . '%');
        }

        return $query;
    }
}
