<?php

namespace App\Repositories\Contracts;

interface BankAccountRepositoryInterface extends BaseRepositoryInterface
{
    public function getByUser($userId);
}
