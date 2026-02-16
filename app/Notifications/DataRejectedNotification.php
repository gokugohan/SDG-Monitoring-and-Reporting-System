<?php

namespace App\Notifications;

use App\Models\DataPoint;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DataRejectedNotification extends Notification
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
            'type' => 'data_rejected',
            'data_point_id' => $this->dataPoint->id,
            'indicator_code' => $this->dataPoint->indicator->code ?? '',
            'indicator_title' => $this->dataPoint->indicator->title ?? '',
            'rejection_reason' => $this->dataPoint->rejection_reason,
            'reviewed_by' => $this->dataPoint->reviewer->name ?? '',
            'message' => 'Your submission for ' . ($this->dataPoint->indicator->code ?? 'indicator') . ' was rejected.',
        ];
    }
}
