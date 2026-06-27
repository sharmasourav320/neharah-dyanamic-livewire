<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
   protected $fillable = [

        'name',
        'designation',
        'company',
        'image',
        'description',
        'rating',
        'status',
        'sort_order',
    ];
}
