<?php

namespace App\Services\LuckyLink;

use App\Jobs\DisableExpiredLinksJob;

final readonly class LinkDispatcher
{
    public function dispatchDisableExpiredLinks(): void
    {
        DisableExpiredLinksJob::dispatch();
    }
}
