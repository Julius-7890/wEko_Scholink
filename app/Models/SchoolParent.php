<?php

namespace App\Models;

use App\Models\Traits\HasSchoolScope;
use Illuminate\Database\Eloquent\Model;

class SchoolParent extends Model
{
    use HasSchoolScope;
    protected $table = 'parents';

    protected $fillable = [
        'school_id',
        'user_id',
        'parent_id',
        'name',
        'relationship',
        'email',
        'phone',
        'address',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'parent_student', 'parent_id', 'student_id')->withTimestamps();
    }
}
