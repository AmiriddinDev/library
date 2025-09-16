<?php

namespace App\Models;

use App\Http\Enums\RentStatusEnum;
use Illuminate\Database\Eloquent\Model;

class Rent extends Model
{
    protected $table = 'rents';
    protected $fillable = [
        'book_id',
        'status',
        'start_date',
        'end_date',
        'return_date',
        'description',
//        'book_id',
        'created_at',
        'updated_at',
    ];

    public function books()
    {
        return $this->hasMany('App\Models\Books');
    }

    public function book()
    {
        return $this->belongsTo('App\Models\Books');
    }
}
