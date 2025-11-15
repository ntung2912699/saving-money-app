<?php

namespace App\Repositories\Eloquent;

use App\Models\UserInfo;
use App\Repositories\Contracts\UserInfoRepositoryInterface;

class UserInfoRepository extends BaseRepository implements UserInfoRepositoryInterface
{
    public function __construct(UserInfo $model)
    {
        parent::__construct($model);
    }

    public function findByUserId($userId)
    {
        return $this->model->where('user_id', $userId)->first();
    }
}
