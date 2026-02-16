<?php

namespace App\Notifications;

use App\Models\DataPoint;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DataSubmittedNotification extends Notification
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
            'type' => 'data_submitted',
            'data_point_id' => $this->dataPoint->id,
            'indicator_code' => $this->dataPoint->indicator->code ?? '',
            'indicator_title' => $this->dataPoint->indicator->title ?? '',
            'organization_name' => $this->dataPoint->organization->name ?? '',
            'submitted_by' => $this->dataPoint->submitter->name ?? '',
            'year' => $this->dataPoint->year,
            'value' => $this->dataPoint->value,
            'message' => ($this->dataPoint->organization->name ?? 'Unknown') . ' submitted data for ' . ($this->dataPoint->indicator->code ?? 'indicator'),
        ];
    }
}
