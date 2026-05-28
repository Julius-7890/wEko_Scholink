<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use Auditable;

    protected $fillable = [
        'school_id',
        'user_id',
        'staff_id',
        'name',
        'role_title',
        'department',
        'salary',
        'payroll_status',
        'email',
        'phone',
        'hired_at',
    ];

    protected function casts(): array
    {
        return [
            'hired_at' => 'date',
            'salary' => 'decimal:2',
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

    public function allowances()
    {
        return $this->hasMany(StaffAllowance::class);
    }

    public function deductions()
    {
        return $this->hasMany(StaffDeduction::class);
    }

    public function payslips()
    {
        return $this->hasMany(Payslip::class);
    }

    public function getTotalAllowances(): float
    {
        return $this->allowances()->sum('amount');
    }

    public function getTotalDeductions(): float
    {
        return $this->deductions()->sum('amount');
    }
}
