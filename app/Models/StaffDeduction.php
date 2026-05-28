<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffDeduction extends Model
{
    use Auditable;

    protected $fillable = [
        'school_id',
        'staff_id',
        'name', // e.g., "Income Tax", "Health Insurance", "Pension"
        'amount',
        'type', // 'fixed', 'percentage', 'monthly'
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

    public function getAmountForSalary(float $baseSalary): float
    {
        if ($this->type === 'percentage') {
            return ($this->amount / 100) * $baseSalary;
        }

        return $this->amount;
    }
}
