<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    protected $fillable = [
        'image_url',
        'tagline',
        'tagline_description',
        'accreditation',
        'total_industry_partner',
        'total_number_of_graduate',
        'image_caption',
        'image_caption_description',
        'image_tagline_circle',
        'image_tagline_box',
        'hero_bottom_tagline',
    ];
}
