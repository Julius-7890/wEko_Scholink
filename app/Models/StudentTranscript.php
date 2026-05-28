<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentTranscript extends Model
{
    use Auditable;

    protected $fillable = [
        'student_id',
        'academic_year_id',
        'gpa',
        'promotion_status',
        'promoted_to_class_id',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'gpa' => 'float',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function promotedToClass()
    {
        return $this->belongsTo(SchoolClass::class, 'promoted_to_class_id');
    }
}
