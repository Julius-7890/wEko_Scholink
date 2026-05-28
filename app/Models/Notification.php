<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use Auditable;

    protected $fillable = [
        'school_id',
        'user_id',
        'title',
        'body',
        'type', // 'fee_reminder', 'exam_result', 'attendance_alert', 'announcement'
        'related_model',
        'related_id',
        'channels', // JSON array: ['email', 'sms', 'whatsapp']
        'status', // 'pending', 'sent', 'failed'
        'sent_at',
        'error_message',
    ];

    protected function casts(): array
    {
        return [
            'channels' => 'array',
            'sent_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        parent::booted();
        static::addGlobalScope(new SchoolScope());
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function markAsSent(): void
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);
    }

    public function markAsFailed(string $error): void
    {
        $this->update([
            'status' => 'failed',
            'error_message' => $error,
        ]);
    }
}
