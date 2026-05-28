<?php

namespace App\Models;

use App\Models\AuditLog;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function ($model) {
            AuditLog::log('create', static::class, $model->id, null, $model->getAttributes());
        });

        static::updated(function ($model) {
            $oldValues = $model->getOriginal();
            $newValues = $model->getChanges();

            if (! empty($newValues)) {
                AuditLog::log('update', static::class, $model->id, $oldValues, $newValues);
            }
        });

        static::deleted(function ($model) {
            AuditLog::log('delete', static::class, $model->id, $model->getAttributes(), null);
        });
    }
}
