<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Judge extends Model
{
    protected $fillable = [
        'contest_id',
        'name',
        'access_code',
    ];

    public function contest()
    {
        return $this->belongsTo(Contest::class);
    }
}
