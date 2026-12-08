<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Throwable;

class AuditLogger
{
    /**
     * Record an activity in the audit log.
     */
    public static function log(
        string $action,
        string $module,
        ?Model $record = null,
        ?string $description = null,
        array $oldValues = [],
        array $newValues = []
    ): ?AuditLog {
        try {
            return AuditLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'module' => $module,
                'record_type' => $record
                    ? class_basename($record)
                    : null,
                'record_id' => $record?->getKey(),
                'description' => $description,
                'old_values' => $oldValues ?: null,
                'new_values' => $newValues ?: null,
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    /**
     * Record a newly created model.
     */
    public static function created(
        string $module,
        Model $record,
        ?string $description = null,
        array $newValues = []
    ): ?AuditLog {
        return self::log(
            'created',
            $module,
            $record,
            $description ?? "Created a new {$module} record.",
            [],
            $newValues
        );
    }

    /**
     * Record an updated model.
     */
    public static function updated(
        string $module,
        Model $record,
        array $oldValues = [],
        array $newValues = [],
        ?string $description = null
    ): ?AuditLog {
        return self::log(
            'updated',
            $module,
            $record,
            $description ?? "Updated a {$module} record.",
            $oldValues,
            $newValues
        );
    }

    /**
     * Record a deleted model.
     */
    public static function deleted(
        string $module,
        ?Model $record = null,
        ?string $description = null,
        array $oldValues = []
    ): ?AuditLog {
        return self::log(
            'deleted',
            $module,
            $record,
            $description ?? "Deleted a {$module} record.",
            $oldValues,
            []
        );
    }

    /**
     * Record a general system action.
     */
    public static function activity(
        string $module,
        string $action,
        string $description,
        ?Model $record = null,
        array $oldValues = [],
        array $newValues = []
    ): ?AuditLog {
        return self::log(
            $action,
            $module,
            $record,
            $description,
            $oldValues,
            $newValues
        );
    }
}
