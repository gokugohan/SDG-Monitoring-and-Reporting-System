<?php

namespace App\Livewire\Admin;

use App\Models\DataPoint;
use App\Models\ImportBatch;
use App\Notifications\ImportBatchReviewedNotification;
use Livewire\Component;

class ImportBatchShow extends Component
{
    public $batchId;

    public $showDeleteModal = false;
    public $dataPointToDelete = null;

    public $showBatchRejectModal = false;
    public $batchRejectionReason = '';

    public function mount($batchId)
    {
        $this->batchId = $batchId;
    }

    public function confirmDelete($dataPointId)
    {
        $this->dataPointToDelete = $dataPointId;
        $this->showDeleteModal = true;
    }

    public function deleteDataPoint()
    {
        if ($this->dataPointToDelete) {
            DataPoint::find($this->dataPointToDelete)?->delete();

            session()->flash('message', 'Data point removed.');
            $this->showDeleteModal = false;
            $this->dataPointToDelete = null;
        }
    }

    protected function pendingRecords()
    {
        return DataPoint::with('submitter')
            ->where('import_batch_id', $this->batchId)
            ->where('approval_status', 'submitted')
            ->get();
    }

    public function approvePending()
    {
        $records = $this->pendingRecords();
        if ($records->isEmpty()) {
            return;
        }

        foreach ($records as $record) {
            $record->update([
                'approval_status' => 'approved',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);
        }

        $this->notifySubmitter($records, 'approved');

        session()->flash('message', $records->count() . ' measurement(s) approved.');
    }

    public function openBatchRejectModal()
    {
        $this->batchRejectionReason = '';
        $this->showBatchRejectModal = true;
    }

    public function rejectPending()
    {
        $this->validate([
            'batchRejectionReason' => 'required|string|min:5',
        ]);

        $records = $this->pendingRecords();
        if ($records->isEmpty()) {
            $this->showBatchRejectModal = false;
            return;
        }

        foreach ($records as $record) {
            $record->update([
                'approval_status' => 'rejected',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'rejection_reason' => $this->batchRejectionReason,
            ]);
        }

        $this->notifySubmitter($records, 'rejected', $this->batchRejectionReason);

        $this->showBatchRejectModal = false;
        $this->batchRejectionReason = '';

        session()->flash('message', $records->count() . ' measurement(s) rejected.');
    }

    protected function notifySubmitter($records, string $decision, ?string $reason = null)
    {
        $submitter = $records->first()->submitter;
        if ($submitter) {
            $batch = ImportBatch::find($this->batchId);
            $submitter->notify(new ImportBatchReviewedNotification($batch, $records->count(), $decision, $reason));
        }
    }

    public function render()
    {
        $batch = ImportBatch::with('user')->findOrFail($this->batchId);

        $records = DataPoint::with(['indicator', 'organization', 'municipality'])
            ->where('import_batch_id', $batch->id)
            ->orderByDesc('id')
            ->get();

        $statusCounts = [
            'submitted' => $records->where('approval_status', 'submitted')->count(),
            'approved' => $records->where('approval_status', 'approved')->count(),
            'rejected' => $records->where('approval_status', 'rejected')->count(),
        ];

        return view('livewire.admin.import-batch-show', [
            'batch' => $batch,
            'records' => $records,
            'statusCounts' => $statusCounts,
        ])->layout('layouts.dashboard');
    }
}
