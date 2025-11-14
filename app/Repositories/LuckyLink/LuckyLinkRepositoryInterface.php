<?php

namespace App\Repositories\LuckyLink;

use App\DTO\DtoInterface;
use App\Models\LuckyLink;

interface LuckyLinkRepositoryInterface
{
    public function create(DtoInterface $dto): LuckyLink;

    public function deactivate(LuckyLink $link): bool;
}
