<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Indicator extends Model
{
    /** @use HasFactory<\Database\Factories\IndicatorFactory> */
    use HasFactory;
    protected $fillable = ['name','value','unit','data_period','source_name','source_url','note'];
    public function values()
    {
        return $this->hasMany(IndicatorValue::class);
        
    }
    public function datasets()
    {
        return $this->hasMany(IndicatorDataset::class);
    }
}
