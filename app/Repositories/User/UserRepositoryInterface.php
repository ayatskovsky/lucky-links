<?php

namespace App\Repositories\User;

use App\DTO\DtoInterface;
use App\Models\User;

interface UserRepositoryInterface
{
    public function create(DtoInterface $dto): User;
}
