<?php

namespace App\Services\LuckyLink;

use App\DTO\LuckyHistoryCreateDto;
use App\DTO\LuckyLinkCreateDto;
use App\Models\LuckyLink;
use App\Repositories\LuckyHistory\LuckyHistoryRepositoryInterface;
use App\Repositories\LuckyLink\LuckyLinkRepositoryInterface;
use App\Services\Calculator\WinAmountCalculator;
use Illuminate\Support\Collection;

final readonly class LuckyLinkService implements LuckyLinkServiceInterface
{
    public function __construct(
        protected LuckyLinkRepositoryInterface $linkRepository,
        protected LuckyHistoryRepositoryInterface $historyRepository,
    ) {}

    public function generateToken(LuckyLink $luckyLink): LuckyLink
    {
        return $this->linkRepository
            ->create(LuckyLinkCreateDto::fromArray([
                'user_id' => $luckyLink->user_id,
            ]));
    }

    public function deactivateLink(LuckyLink $luckyLink): void
    {
        $this->linkRepository->deactivate($luckyLink);
    }

    public function playLucky(LuckyLink $luckyLink): array
    {
        $number = rand(1, 1000);
        $lucky_link_id = $luckyLink->id;
        $win = $number % 2 === 0;
        $win_amount = WinAmountCalculator::calculate($number, $win);
        $historyDto = LuckyHistoryCreateDto::fromArray(compact('lucky_link_id', 'number', 'win', 'win_amount'));

        return $this->historyRepository->add($historyDto)->toArray();
    }

    public function getHistory(LuckyLink $luckyLink, int $limit = 3): Collection
    {
        return $luckyLink->histories()->limit($limit)->get();
    }
}
