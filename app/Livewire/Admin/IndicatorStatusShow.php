<?php

namespace App\Livewire\Admin;

use App\Models\DataPoint;
use App\Models\IndicatorStatus;
use Livewire\Component;
use Livewire\WithPagination;

class IndicatorStatusShow extends Component
{
    use WithPagination;

    public $statusId;

    public function mount($statusId)
    {
        $this->statusId = $statusId;
    }

    public function render()
    {
        $status = IndicatorStatus::withCount('indicators')->findOrFail($this->statusId);

        $indicators = $status->indicators()
            ->with(['sdg', 'category'])
            ->orderBy('code')
            ->paginate(15);

        $dataPointsCount = DataPoint::whereHas('indicator', function ($q) {
            $q->where('status_id', $this->statusId);
        })->count();

        return view('livewire.admin.indicator-status-show', [
            'status' => $status,
            'indicators' => $indicators,
            'dataPointsCount' => $dataPointsCount,
        ])->layout('layouts.dashboard');
    }
}
