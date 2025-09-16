<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $table = 'authors';
    protected $primaryKey = 'id';

    protected $fillable = [
        'first_name',
        'last_name',
        'birthday_date',
        'description',
        'deleted_at',
        'created_at',
        'updated_at',
    ];

    public function book()
    {
        return $this->belongsTo('App\Models\Books', 'id', 'author_id');
    }
}
