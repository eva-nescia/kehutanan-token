<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndicatorValue extends Model
{
    protected $fillable = [
        'indicator_id',
        'dimension',
        'year',
        'region',
        'category',
        'value',
    ];
}
