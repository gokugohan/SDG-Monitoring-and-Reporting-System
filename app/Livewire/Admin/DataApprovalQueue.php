<?php

namespace App\Livewire\Admin;

use App\Models\DataPoint;
use App\Notifications\DataApprovedNotification;
use App\Notifications\DataRejectedNotification;
use Livewire\Component;
use Livewire\WithPagination;

class DataApprovalQueue extends Component
{
    use WithPagination;

    public $statusFilter = 'submitted';
    public $showRejectModal = false;
    public $rejectingId = null;
    public $rejectionReason = '';

    public function approve(int $id): void
    {
        $dataPoint = DataPoint::with(['indicator', 'submitter', 'reviewer'])->findOrFail($id);
        $dataPoint->update([
            'approval_status' => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_reason' => null,
        ]);

        $dataPoint->refresh();
        if ($dataPoint->submitter) {
            $dataPoint->submitter->notify(new DataApprovedNotification($dataPoint));
        }

        session()->flash('message', 'Data point approved.');
    }

    public function openRejectModal(int $id): void
    {
        $this->rejectingId = $id;
        $this->rejectionReason = '';
        $this->showRejectModal = true;
    }

    public function reject(): void
    {
        $this->validate(['rejectionReason' => 'required|string|min:5']);

        $dataPoint = DataPoint::with(['indicator', 'submitter', 'reviewer'])->findOrFail($this->rejectingId);
        $dataPoint->update([
            'approval_status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_reason' => $this->rejectionReason,
        ]);

        $dataPoint->refresh();
        if ($dataPoint->submitter) {
            $dataPoint->submitter->notify(new DataRejectedNotification($dataPoint));
        }

        $this->showRejectModal = false;
        $this->rejectingId = null;
        $this->rejectionReason = '';

        session()->flash('message', 'Data point rejected.');
    }

    public function render()
    {
        $dataPoints = DataPoint::with(['indicator.sdg', 'organization', 'submitter', 'municipality'])
            ->when($this->statusFilter, fn($q) => $q->where('approval_status', $this->statusFilter))
            ->orderBy('submitted_at', 'desc')
            ->paginate(15);

        $counts = [
            'submitted' => DataPoint::where('approval_status', 'submitted')->count(),
            'approved' => DataPoint::where('approval_status', 'approved')->count(),
            'rejected' => DataPoint::where('approval_status', 'rejected')->count(),
        ];

        return view('livewire.admin.data-approval-queue', [
            'dataPoints' => $dataPoints,
            'counts' => $counts,
        ])->layout('layouts.dashboard');
    }
}
