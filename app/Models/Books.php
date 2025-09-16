<?php

namespace App\Models;

use App\Http\Enums\BookStatusEnum;
use App\Http\Enums\RentStatusEnum;
use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    protected $table = 'books';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'author_id',
        'book_id',
        'status',
        'price',
        'description',
        'deleted_at',
        'created_at',
        'updated_at'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($book) {
            do {
                $book_id = rand(10000, 99999);
            } while (self::where('book_id', $book_id)->exists());

            $book->book_id = $book_id;
        });
    }

    public function authors()
    {
        return $this->hasMany('App\Models\Author', 'id', 'author_id');
    }

    public function author()
    {
        return $this->belongsTo('App\Models\Author');
    }

    public function rent()
    {
        return $this->hasOne('App\Models\Rent', 'book_id', 'book_id');
    }
}
