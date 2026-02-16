<?php

namespace App\Livewire\Contributor;

use App\Models\DataPoint;
use Livewire\Component;
use Livewire\WithPagination;

class SubmissionStatus extends Component
{
    use WithPagination;

    public $statusFilter = '';

    public function render()
    {
        $user = auth()->user();

        $dataPoints = DataPoint::with(['indicator.sdg', 'municipality', 'reviewer'])
            ->where('organization_id', $user->organization_id)
            ->when($this->statusFilter, fn($q) => $q->where('approval_status', $this->statusFilter))
            ->orderBy('submitted_at', 'desc')
            ->paginate(15);

        $counts = [
            'submitted' => DataPoint::where('organization_id', $user->organization_id)->where('approval_status', 'submitted')->count(),
            'approved' => DataPoint::where('organization_id', $user->organization_id)->where('approval_status', 'approved')->count(),
            'rejected' => DataPoint::where('organization_id', $user->organization_id)->where('approval_status', 'rejected')->count(),
        ];

        return view('livewire.contributor.submission-status', [
            'dataPoints' => $dataPoints,
            'counts' => $counts,
        ])->layout('layouts.dashboard');
    }
}
