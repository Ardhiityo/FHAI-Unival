<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatisticTagline extends Model
{
    protected $table = 'statistic_tagline';

    protected $fillable = [
        'tagline',
    ];
}
