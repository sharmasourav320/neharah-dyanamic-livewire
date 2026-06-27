<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
   protected $fillable = [
    'heading',
    'description',
    'image_one',
    'image_two',
    'image_three',
    'button_text',
    'button_link',
    'why_choose_heading',
    'why_choose_description',
    'why_choose_image',
    'conversion_rate',
    'saved_per_month',
    'projects_completed',
    'satisfied_customers',
    'revenue'
];
}
