<?php

namespace App\Services\LuckyLink;

use App\Models\LuckyLink;
use Illuminate\Support\Collection;

interface LuckyLinkServiceInterface
{
    public function generateToken(LuckyLink $luckyLink): LuckyLink;

    public function deactivateLink(LuckyLink $luckyLink): void;

    public function playLucky(LuckyLink $luckyLink): array;

    public function getHistory(LuckyLink $luckyLink, int $limit = 3): Collection;
}
