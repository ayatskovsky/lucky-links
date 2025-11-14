<?php

namespace App\Repositories\LuckyHistory;

use App\DTO\DtoInterface;
use App\Models\LuckyHistory;
use Illuminate\Database\Eloquent\Collection;

interface LuckyHistoryRepositoryInterface
{
    public function add(DtoInterface $dto): LuckyHistory;

    public function getLatest(int $luckyLinkId, int $limit = 3): Collection;
}
