<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavingGoal extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'target_amount',
        'saved_amount',
        'start_date',
        'end_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dailyPlans()
    {
        return $this->hasMany(DailySavingPlan::class, 'goal_id');
    }
}
