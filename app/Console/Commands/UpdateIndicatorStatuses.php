<?php

namespace App\Console\Commands;

use App\Services\IndicatorStatusService;
use Illuminate\Console\Command;

class UpdateIndicatorStatuses extends Command
{
    protected $signature = 'indicators:update-status {--indicator= : Update a specific indicator by ID}';
    protected $description = 'Recalculate indicator statuses based on current data';

    public function handle(IndicatorStatusService $service): int
    {
        $indicatorId = $this->option('indicator');

        if ($indicatorId) {
            $service->updateIndicator((int) $indicatorId);
            $this->info("Status updated for indicator #{$indicatorId}.");
        } else {
            $count = $service->updateAllIndicators();
            $this->info("Status updated for {$count} indicators.");
        }

        return self::SUCCESS;
    }
}
