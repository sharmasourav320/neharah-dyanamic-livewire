<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pricings extends Model
{
     
    protected $fillable = [
        'title',
        'price',
        'duration',
        'description',
        'features',
        'is_featured',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'features' => 'array',
        'is_featured' => 'boolean',
        'status' => 'boolean',
    ];
}
