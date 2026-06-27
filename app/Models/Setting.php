<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    //
    protected $fillable = [
    'website_name',
    'website_logo',
    'footer_logo',

    'google_tag',
    'header_color',
    'footer_color',
    'button_color',
    'phone',
    'email',
    'address',
    'facebook',
    'instagram',
    'youtube'
];
}
