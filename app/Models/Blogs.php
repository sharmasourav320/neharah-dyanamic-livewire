<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blogs extends Model
{
    //
    protected $fillable = [
        'title',
        'slug',
        'category',
        'featured_image',
        'content',
        'tags',
        'status',
        'sort_order'
    ];
}
