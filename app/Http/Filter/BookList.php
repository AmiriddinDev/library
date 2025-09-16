<?php
namespace App\Http\Filter;

use App\Models\Books;
use Illuminate\Http\Request;

class BookList
{
    protected $request;
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function applyFilter()
    {
        $query = Books::query()->orderBy('created_at', 'desc');

        if ($this->request->filled('name')) {
            $query->where('name', 'like', '%' . $this->request->name . '%');
        }

        if ($this->request->filled('author_name')) {
            $query->whereHas('author', function ($model) {
                $model->where('first_name', 'like', '%' . $this->request->author_name . '%')
                    ->orWhere('last_name', 'like', '%' . $this->request->author_name . '%');
            });
        }

        if ($this->request->filled('book_id')) {
            $query->where('book_id', '%' . $this->request->book_id . '%');
        }

        if ($this->request->filled('status')) {
            $query->where('status', '%' . $this->request->status . '%');
        }

        return $query;
    }
}
