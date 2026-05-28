<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    use Auditable;

    protected $fillable = [
        'school_id',
        'student_id',
        'exam_id',
        'term_id',
        'grading_scale_id',
        'marks_obtained',
        'grade',
        'remarks',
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

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function term()
    {
        return $this->belongsTo(Term::class);
    }

    public function gradingScale()
    {
        return $this->belongsTo(GradingScale::class);
    }
}
