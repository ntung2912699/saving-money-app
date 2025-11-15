<?php

namespace App\Repositories\Contracts;

interface SavingGoalRepositoryInterface extends BaseRepositoryInterface
{
    public function getByUser($userId);
}
