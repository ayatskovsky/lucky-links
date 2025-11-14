<?php

namespace App\Repositories\LuckyHistory;

use App\DTO\DtoInterface;
use App\Models\LuckyHistory;
use Illuminate\Database\Eloquent\Collection;

final readonly class LuckyHistoryRepository implements LuckyHistoryRepositoryInterface
{
    public function add(DtoInterface $dto): LuckyHistory
    {
        return LuckyHistory::create($dto->toArray());
    }

    public function getLatest(int $luckyLinkId, int $limit = 3): Collection
    {
        return LuckyHistory::where('lucky_link_id', $luckyLinkId)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
    }
}
