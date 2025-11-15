<?php

namespace App\Repositories\Eloquent;

use App\Models\DailySavingPlan;
use App\Repositories\Contracts\DailySavingPlanRepositoryInterface;

class DailySavingPlanRepository extends BaseRepository implements DailySavingPlanRepositoryInterface
{
    public function __construct(DailySavingPlan $model)
    {
        parent::__construct($model);
    }

    public function getByGoal($goalId)
    {
        return $this->model->where('goal_id', $goalId)->get();
    }
}
