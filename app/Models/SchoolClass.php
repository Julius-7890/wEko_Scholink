<?php

namespace App\Models;

use App\Models\Traits\HasSchoolScope;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    use HasSchoolScope;
    protected $fillable = [

        'name',
        'school_id',
        'code',
        'section',
        'class_teacher',
        'capacity',
        'description',

    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class, 'class_id');
    }
}
