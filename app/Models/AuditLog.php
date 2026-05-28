<?php

namespace App\Models;

use App\Models\Traits\HasSchoolScope;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasSchoolScope;
    protected $fillable = [
        'user_id',
        'school_id',
        'action',
        'model_type',
        'model_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public static function log(string $action, string $modelType, mixed $modelId, ?array $oldValues = null, ?array $newValues = null): self
    {
        $user = auth()->user();

        return self::create([
            'user_id' => $user?->id,
            'school_id' => $user?->school_id,
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
