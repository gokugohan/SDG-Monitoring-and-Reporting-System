<?php

namespace App\Observers;

use App\Models\DataPoint;
use App\Services\IndicatorStatusService;

class DataPointObserver
{
    public function __construct(protected IndicatorStatusService $service)
    {
    }

    public function created(DataPoint $dataPoint): void
    {
        $this->recalculate($dataPoint);
    }

    public function updated(DataPoint $dataPoint): void
    {
        $this->recalculate($dataPoint);
    }

    public function deleted(DataPoint $dataPoint): void
    {
        $this->recalculate($dataPoint);
    }

    public function restored(DataPoint $dataPoint): void
    {
        $this->recalculate($dataPoint);
    }

    protected function recalculate(DataPoint $dataPoint): void
    {
        if ($dataPoint->indicator_id) {
            $this->service->updateIndicator($dataPoint->indicator_id);
        }
    }
}
