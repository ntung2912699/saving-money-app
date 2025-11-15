<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySavingPlan extends Model
{
    protected $table = 'daily_saving_plan';

    protected $fillable = [
        'goal_id',
        'date',
        'suggested_amount',
        'actual_amount',
        'is_completed',
    ];

    public function goal()
    {
        return $this->belongsTo(SavingGoal::class, 'goal_id');
    }
}
