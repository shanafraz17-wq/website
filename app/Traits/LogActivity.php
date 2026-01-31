<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait LogActivity
{
    protected static function bootLogActivity()
    {
        if (!Auth::check()) {
            return;
        }

        foreach (static::getActivitiesToLog() as $event) {
            static::$event(function ($model) use ($event) {
                static::logActivity($model, $event);
            });
        }
    }

    protected static function getActivitiesToLog(): array
    {
        return ['created', 'updated', 'deleted'];
    }

    protected static function logActivity($model, string $action)
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => ucfirst($action) . " " . class_basename($model) . " #" . $model->id,
        ]);
    }
}