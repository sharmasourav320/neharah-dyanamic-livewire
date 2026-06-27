<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
      protected $fillable = [

        'title',
        'slug',
        'experience',
        'location',
        'vacancy',
        'description',
        'status',
        'sort_order'

    ];
}
