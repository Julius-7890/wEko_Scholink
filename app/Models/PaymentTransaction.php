<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    use Auditable;

    protected $fillable = [
        'school_id',
        'fee_payment_id',
        'student_id',
        'amount',
        'payment_method', // 'orange_money', 'mtn_mobile_money', 'bank_transfer', 'cash', 'cheque'
        'provider_reference', // Reference from payment provider
        'transaction_reference', // Internal transaction ID
        'status', // 'initiated', 'pending', 'completed', 'failed', 'reconciled'
        'reconciled_at',
        'reconciliation_notes',
        'error_message',
        'metadata', // JSON: provider-specific data
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'reconciled_at' => 'datetime',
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

    public function feePayment()
    {
        return $this->belongsTo(FeePayment::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function markAsCompleted(): void
    {
        $this->update(['status' => 'completed']);
        $this->feePayment?->update(['status' => 'Paid']);
    }

    public function markAsReconciled(string $notes = ''): void
    {
        $this->update([
            'status' => 'reconciled',
            'reconciled_at' => now(),
            'reconciliation_notes' => $notes,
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
