<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        foreach (static::getRecordActivityEvents() as $event) {
            static::$event(function (Model $model) use ($event) {
                $model->recordActivity($event);
            });
        }
    }

    protected static function getRecordActivityEvents(): array
    {
        return ['created', 'updated', 'deleted'];
    }

    protected function recordActivity(string $event)
    {
        $properties = null;

        if ($event === 'updated') {
            $properties = [
                'old' => array_intersect_key($this->getRawOriginal(), $this->getDirty()),
                'new' => $this->getDirty(),
            ];
        } elseif ($event === 'created') {
            $properties = ['attributes' => $this->getAttributes()];
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'log_name' => static::class,
            'model_type' => get_class($this),
            'model_id' => $this->getKey(),
            'event' => $event,
            'properties' => $properties,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}
