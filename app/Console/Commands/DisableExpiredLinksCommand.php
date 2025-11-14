<?php

namespace App\Console\Commands;

use App\Services\LuckyLink\LinkDispatcher;
use Illuminate\Console\Command;

class DisableExpiredLinksCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'links:disable-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Disable all expired lucky links daily';

    public function __construct(protected LinkDispatcher $linkDispatcher)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->linkDispatcher->dispatchDisableExpiredLinks();

        $this->info('DisableExpiredLinksJob dispatched via LinkDispatcher.');

        return self::SUCCESS;
    }
}
