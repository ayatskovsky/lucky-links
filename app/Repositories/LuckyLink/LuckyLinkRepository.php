<?php

namespace App\Repositories\LuckyLink;

use App\DTO\DtoInterface;
use App\Models\LuckyLink;

final readonly class LuckyLinkRepository implements LuckyLinkRepositoryInterface
{
    public function create(DtoInterface $dto): LuckyLink
    {
        return LuckyLink::create($dto->toArray());
    }

    public function deactivate(LuckyLink $link): bool
    {
        return $link->update(['is_active' => false]);
    }
}
