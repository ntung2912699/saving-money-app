<?php

namespace App\Repositories\Contracts;

interface UserInfoRepositoryInterface extends BaseRepositoryInterface
{
    public function findByUserId($userId);
}
