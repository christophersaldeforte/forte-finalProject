<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contest extends Model
{
    protected $fillable = [
        'name',
        'contest_type',
        'number_of_judges',
        'number_of_contestants',
        'tabulator_name',
        'logo_path',
        'pageant_logo',
        'is_active',
        'is_completed',
    ];

    public function exposures()
    {
        return $this->hasMany(Exposure::class)->orderBy('order');
    }

    public function contestants()
    {
        return $this->hasMany(Contestant::class)->orderBy('number');
    }

    public function judges()
    {
        return $this->hasMany(Judge::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }

    public function typeLabel(): string
    {
        return match ($this->contest_type) {
            'double' => 'Double Contestant',
            'group' => 'Group Contest',
            default => 'Single Contestant',
        };
    }
}
