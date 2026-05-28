<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffAllowance extends Model
{
    use Auditable;

    protected $fillable = [
        'school_id',
        'staff_id',
        'name', // e.g., "Housing Allowance", "Transport", "Meal"
        'amount',
        'type', // 'fixed', 'monthly', 'occasional'
        'effective_from',
        'effective_to',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'effective_from' => 'date',
            'effective_to' => 'date',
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

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function isActive(): bool
    {
        $today = now()->toDateString();

        return (! $this->effective_from || $this->effective_from <= $today)
            && (! $this->effective_to || $this->effective_to >= $today);
    }
}
