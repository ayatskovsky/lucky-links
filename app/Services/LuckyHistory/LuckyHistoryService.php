<?php

namespace App\Services\LuckyHistory;

use App\DTO\DtoInterface;
use App\Models\LuckyHistory;
use App\Repositories\LuckyHistory\LuckyHistoryRepositoryInterface;
use App\Repositories\LuckyLink\LuckyLinkRepositoryInterface;
use Illuminate\Support\Collection;

final readonly class LuckyHistoryService implements LuckyHistoryServiceInterface
{
    public function __construct(
        protected LuckyHistoryRepositoryInterface $repository,
        protected LuckyLinkRepositoryInterface $linkRepository,
    ) {}

    public function addHistory(DtoInterface $dto): LuckyHistory
    {
        return $this->repository->add($dto);
    }

    public function latestHistory(int $luckyLinkId, int $limit = 3): Collection
    {
        return $this->repository->getLatest($luckyLinkId, $limit);
    }
}
