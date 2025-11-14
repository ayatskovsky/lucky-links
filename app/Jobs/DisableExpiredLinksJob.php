<?php

namespace App\Jobs;

use App\Models\LuckyLink;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DisableExpiredLinksJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     *
     * @throws \Exception
     */
    public function handle(): void
    {
        try {
            $count = LuckyLink::where('is_active', true)
                ->where('expires_at', '<=', now())
                ->update(['is_active' => false]);

            $message = "Disabled {$count} expired lucky links.";
            Log::info($message);
        } catch (\Exception $e) {
            Log::error("DisableExpiredLinksJob failed: {$e->getMessage()}");
            throw $e;
        }
    }
}
