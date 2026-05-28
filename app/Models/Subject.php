<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Teacher;
use App\Models\SchoolClass;

class Subject extends Model
{
    use Auditable;

    protected $fillable = [
        'school_id',
        'name',
        'code',
        'teacher_id',
        'class_id',
        'credit',
        'description',
    ];

    protected static function booted(): void
    {
        parent::booted();

        static::saving(function (Subject $subject) {
            if ($subject->school_id) {
                return;
            }

            if ($subject->teacher_id) {
                $subject->school_id = Teacher::withoutGlobalScopes()->whereKey($subject->teacher_id)->value('school_id');
            }

            if (! $subject->school_id && $subject->class_id) {
                $subject->school_id = SchoolClass::withoutGlobalScopes()->whereKey($subject->class_id)->value('school_id');
            }
        });

        static::addGlobalScope(new SchoolScope());
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
}
