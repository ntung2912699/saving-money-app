<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserInfo extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'address',
        'dob',
        'monthly_income',
        'monthly_spending',
        'saving_style',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
