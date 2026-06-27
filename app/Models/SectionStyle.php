<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SectionStyle extends Model
{
    //
    protected $fillable = [

        'section_name',
        'background_type',
        'background_color',
        'background_image',
        'text_color',
        'status'

    ];
}
