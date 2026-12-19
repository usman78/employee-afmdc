<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBookReturn extends Model
{
    protected $table = 'mis.lib_book_return';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = ['acknowledged_by', 'acknowledged_at'];
    
}
