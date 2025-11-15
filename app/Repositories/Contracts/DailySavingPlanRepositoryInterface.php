<?php

namespace App\Repositories\Contracts;

interface DailySavingPlanRepositoryInterface extends BaseRepositoryInterface
{
    public function getByGoal($goalId);
}
