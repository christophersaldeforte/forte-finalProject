<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contestant extends Model
{
    protected $fillable = [
        'contest_id',
        'number',
        'name',
        'second_name',
        'team_name',
        'gender',
    ];

    public function contest()
    {
        return $this->belongsTo(Contest::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }

    public function displayName(): string
    {
        if ($this->contest?->contest_type === 'double' && $this->second_name) {
            return $this->name . ' / ' . $this->second_name;
        }

        return $this->name;
    }
}
