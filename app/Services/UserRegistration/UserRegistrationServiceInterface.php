<?php

namespace App\Services\UserRegistration;

use App\DTO\DtoInterface;
use App\Models\LuckyLink;

interface UserRegistrationServiceInterface
{
    public function generateLink(DtoInterface $dto): LuckyLink;
}
