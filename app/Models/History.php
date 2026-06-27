<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    //
       protected $fillable = [

        'year',
        'description',
        'sort_order',
        'status'

    ];
}
