<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payslip extends Model
{
    use Auditable;

    protected $fillable = [
        'school_id',
        'staff_id',
        'month',
        'year',
        'base_salary',
        'total_allowances',
        'total_deductions',
        'gross_salary',
        'net_salary',
        'status', // 'draft', 'generated', 'approved', 'paid', 'archived'
        'payment_method',
        'payment_date',
        'notes',
        'pdf_path',
    ];

    protected function casts(): array
    {
        return [
            'base_salary' => 'decimal:2',
            'total_allowances' => 'decimal:2',
            'total_deductions' => 'decimal:2',
            'gross_salary' => 'decimal:2',
            'net_salary' => 'decimal:2',
            'payment_date' => 'date',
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

    public function calculateNetSalary(): float
    {
        $this->gross_salary = $this->base_salary + $this->total_allowances;

        return $this->gross_salary - $this->total_deductions;
    }

    public function markAsPaid(): void
    {
        $this->update([
            'status' => 'paid',
            'payment_date' => now(),
        ]);
    }
}
