<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePage extends Model
{
    protected $fillable = [
        'banner_heading',
        'banner_text',
        'banner_design_one',
        'banner_design_two',
        'banner_design_three',

        'banner_arrow_content',
        'banner_arrow_link',
        'banner_button_content',

        'button_inside_image',
        'banner_image',

        'about_us_heading',
        'about_bottom_content',

        'about_us_our_mission',
        'about_us_our_vision',

        'about_image_1',
        'about_image_2',
        'about_background_image',

        'get_in_touch_content',
    ];
}