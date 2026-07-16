<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    protected $fillable = [
        'contest_id',
        'exposure_id',
        'contestant_id',
        'judge_id',
        'criteria_id',
        'score_value',
        'final_score',
    ];

    public function contest()
    {
        return $this->belongsTo(Contest::class);
    }

    public function exposure()
    {
        return $this->belongsTo(Exposure::class);
    }

    public function contestant()
    {
        return $this->belongsTo(Contestant::class);
    }

    public function judge()
    {
        return $this->belongsTo(Judge::class);
    }

    public function criterion()
    {
        return $this->belongsTo(Criterion::class, 'criteria_id');
    }
}
