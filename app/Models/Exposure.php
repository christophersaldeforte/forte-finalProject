<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exposure extends Model
{
    protected $fillable = [
        'contest_id',
        'title',
        'order',
        'is_final',
        'carry_over_percentage',
        'top_n_qualifiers',
        'is_locked',
    ];

    public function contest()
    {
        return $this->belongsTo(Contest::class);
    }

    public function criteria()
    {
        return $this->hasMany(Criterion::class)->orderBy('sort_order');
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }
}
