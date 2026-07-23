<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UserShow extends Component
{
    use WithPagination;

    public $userId;

    public function mount($userId)
    {
        $this->userId = $userId;
    }

    public function render()
    {
        $user = User::with('organization')->findOrFail($this->userId);

        $submittedCount = $user->submittedDataPoints()->count();
        $approvedCount = $user->submittedDataPoints()->where('approval_status', 'approved')->count();
        $pendingCount = $user->submittedDataPoints()->where('approval_status', 'submitted')->count();
        $rejectedCount = $user->submittedDataPoints()->where('approval_status', 'rejected')->count();
        $reviewedCount = $user->reviewedDataPoints()->count();
        $importBatchCount = $user->importBatches()->count();

        $submittedDataPoints = $user->submittedDataPoints()
            ->with(['indicator.sdg', 'municipality', 'organization'])
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'submittedPage');

        $reviewedDataPoints = $user->reviewedDataPoints()
            ->with(['indicator.sdg', 'submitter'])
            ->orderByDesc('reviewed_at')
            ->paginate(10, ['*'], 'reviewedPage');

        $importBatches = $user->importBatches()
            ->withCount(['dataPoints', 'dataPoints as pending_count' => fn($q) => $q->where('approval_status', 'submitted')])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $activityLogs = $user->activityLogs()
            ->orderByDesc('created_at')
            ->paginate(15, ['*'], 'activityPage');

        return view('livewire.admin.user-show', [
            'user' => $user,
            'submittedCount' => $submittedCount,
            'approvedCount' => $approvedCount,
            'pendingCount' => $pendingCount,
            'rejectedCount' => $rejectedCount,
            'reviewedCount' => $reviewedCount,
            'importBatchCount' => $importBatchCount,
            'submittedDataPoints' => $submittedDataPoints,
            'reviewedDataPoints' => $reviewedDataPoints,
            'importBatches' => $importBatches,
            'activityLogs' => $activityLogs,
        ])->layout('layouts.dashboard');
    }
}
