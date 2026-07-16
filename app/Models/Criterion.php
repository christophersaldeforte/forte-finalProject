<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criterion extends Model
{
    protected $fillable = [
        'exposure_id',
        'name',
        'weight_percentage',
        'min_score',
        'max_score',
        'sort_order',
    ];

    public function exposure()
    {
        return $this->belongsTo(Exposure::class);
    }
}
