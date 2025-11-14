<?php

namespace App\Services\LuckyHistory;

use App\DTO\DtoInterface;
use App\Models\LuckyHistory;
use Illuminate\Support\Collection;

interface LuckyHistoryServiceInterface
{
    public function addHistory(DtoInterface $dto): LuckyHistory;

    public function latestHistory(int $luckyLinkId, int $limit = 3): Collection;
}
