<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class BookStatResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'book_id'    => $this->book_id,
            'book_name'  => optional($this->book)->name,
            'author'     => optional($this->book)->author->first_name . " " . optional($this->book)->author->last_name,
            'read_count' => $this->read_count,
        ];
    }
}
