<?php

namespace App\Console\Commands;

use App\Models\Indicator;
use App\Models\Organization;
use App\Models\User;
use App\Notifications\MissingDataReminderNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendMissingDataReminders extends Command
{
    protected $signature = 'reminders:missing-data';
    protected $description = 'Send reminders to organizations with overdue indicator data';

    public function handle(): int
    {
        $currentYear = (int) date('Y');
        $organizations = Organization::with('indicators', 'users')->get();
        $sent = 0;

        foreach ($organizations as $org) {
            $overdueCount = $org->indicators->filter(function ($indicator) use ($currentYear) {
                $latest = $indicator->dataPoints()->approved()->orderBy('year', 'desc')->first();
                return !$latest || $latest->year < ($currentYear - 1);
            })->count();

            if ($overdueCount > 0) {
                $contributors = $org->users->where('role', 'contributor');
                if ($contributors->isNotEmpty()) {
                    Notification::send($contributors, new MissingDataReminderNotification($overdueCount, $org->name));
                    $sent += $contributors->count();
                }
            }
        }

        $this->info("Sent {$sent} reminder notifications.");
        return self::SUCCESS;
    }
}
