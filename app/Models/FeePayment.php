<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeePayment extends Model
{
    use Auditable;

    protected $fillable = [
        'school_id',
        'student_id',
        'amount',
        'payment_date',
        'category',
        'status',
        'payment_method',
        'payer_name',
        'payer_phone',
        'reference',
        'notes',
    ];

    protected static function booted(): void
    {
        parent::booted();
        static::addGlobalScope(new SchoolScope());
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
