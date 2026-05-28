<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use Auditable;

    protected $fillable = [

        'teacher_id',
        'school_id',
        'user_id',
        'first_name',
        'last_name',
        'gender',
        'email',
        'phone',
        'qualification',
        'subject_specialty',
        'salary',
        'address',
        'photo',

    ];

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
