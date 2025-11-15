<?php

namespace App\Repositories\Eloquent;

use App\Models\SavingGoal;
use App\Repositories\Contracts\SavingGoalRepositoryInterface;

class SavingGoalRepository extends BaseRepository implements SavingGoalRepositoryInterface
{
    public function __construct(SavingGoal $model)
    {
        parent::__construct($model);
    }

    public function getByUser($userId)
    {
        return $this->model->where('user_id', $userId)->get();
    }
}
