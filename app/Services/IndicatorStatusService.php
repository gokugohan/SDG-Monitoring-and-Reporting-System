<?php

namespace App\Services;

use App\Models\Indicator;
use App\Models\IndicatorStatus;

class IndicatorStatusService
{
    protected array $statusCache = [];

    public function updateIndicator(int $indicatorId): void
    {
        $indicator = Indicator::find($indicatorId);
        if (!$indicator) {
            return;
        }

        $progress = $indicator->progress_to_target;
        $statusName = $this->getStatusNameForScore($progress);
        $status = $this->resolveStatus($statusName);

        if (!$status) {
            return;
        }

        $indicator->calculated_status_id = $status->id;

        if (!$indicator->status_override) {
            $indicator->status_id = $status->id;
        }

        $indicator->saveQuietly();
    }

    public function updateAllIndicators(): int
    {
        $indicators = Indicator::all();
        $count = 0;

        foreach ($indicators as $indicator) {
            $this->updateIndicator($indicator->id);
            $count++;
        }

        return $count;
    }

    public function getStatusNameForScore(?float $score): string
    {
        if ($score === null) {
            return 'No Data';
        }
        if ($score >= 85) {
            return 'Achieved';
        }
        if ($score >= 65) {
            return 'On Track';
        }
        if ($score >= 50) {
            return 'Needs Attention';
        }
        return 'At Risk';
    }

    protected function resolveStatus(string $name): ?IndicatorStatus
    {
        if (!isset($this->statusCache[$name])) {
            $this->statusCache[$name] = IndicatorStatus::where('name', $name)->first();
        }

        return $this->statusCache[$name];
    }
}
