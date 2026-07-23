<?php

namespace App\Notifications;

use App\Models\ImportBatch;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ImportBatchReviewedNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected ImportBatch $batch,
        protected int $count,
        protected string $decision, // 'approved' or 'rejected'
        protected ?string $rejectionReason = null,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $label = $this->batch->filename ?? 'Import #' . $this->batch->id;
        $measurement = $this->count === 1 ? 'measurement' : 'measurements';

        return [
            'type' => $this->decision === 'approved' ? 'data_approved' : 'data_rejected',
            'import_batch_id' => $this->batch->id,
            'rejection_reason' => $this->rejectionReason,
            'message' => "{$this->count} {$measurement} from your import \"{$label}\" {$this->pastTense()}.",
        ];
    }

    protected function pastTense(): string
    {
        return $this->decision === 'approved' ? 'were approved' : 'were rejected';
    }
}
