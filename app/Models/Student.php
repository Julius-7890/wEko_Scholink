<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Student extends Model
{
    protected static function booted(): void
    {
        static::addGlobalScope('school', function ($query) {
            $user = auth()->user();

            if ($user && ! $user->isSuperAdmin() && $user->school_id) {
                $query->where('school_id', $user->school_id);
            }
        });
    }

    use Auditable;

    protected $fillable = [
        'student_id',
        'school_id',
        'user_id',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'email',
        'phone',
        'address',
        'class_id',
        'guardian_name',
        'guardian_phone',
        'photo',
    ];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parents()
    {
        return $this->belongsToMany(SchoolParent::class, 'parent_student', 'student_id', 'parent_id')->withTimestamps();
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }

    public function feePayments()
    {
        return $this->hasMany(FeePayment::class);
    }

    public function transcripts()
    {
        return $this->hasMany(StudentTranscript::class);
    }
}
