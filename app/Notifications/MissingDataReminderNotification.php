<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MissingDataReminderNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected int $overdueCount,
        protected string $organizationName
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'missing_data_reminder',
            'overdue_count' => $this->overdueCount,
            'organization_name' => $this->organizationName,
            'message' => "You have {$this->overdueCount} indicators with overdue data submissions.",
        ];
    }
}
