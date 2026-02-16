<?php

namespace App\Notifications;

use App\Models\DataPoint;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DataApprovedNotification extends Notification
{
    use Queueable;

    public function __construct(protected DataPoint $dataPoint)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'data_approved',
            'data_point_id' => $this->dataPoint->id,
            'indicator_code' => $this->dataPoint->indicator->code ?? '',
            'indicator_title' => $this->dataPoint->indicator->title ?? '',
            'reviewed_by' => $this->dataPoint->reviewer->name ?? '',
            'message' => 'Your submission for ' . ($this->dataPoint->indicator->code ?? 'indicator') . ' has been approved.',
        ];
    }
}
