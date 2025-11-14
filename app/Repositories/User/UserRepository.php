<?php

namespace App\Repositories\User;

use App\DTO\DtoInterface;
use App\Models\User;

final readonly class UserRepository implements UserRepositoryInterface
{
    public function create(DtoInterface $dto): User
    {
        return User::create($dto->toArray());
    }
}
