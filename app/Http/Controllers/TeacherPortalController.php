<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Result;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeacherPortalController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $teacher = Teacher::with(['school', 'subjects.schoolClass'])
            ->where('user_id', $user->id)
            ->orWhere(function ($query) use ($user) {
                $query->where('email', $user->email)
                    ->when($user->school_id, fn ($teacherQuery) => $teacherQuery->where('school_id', $user->school_id));
            })
            ->first();

        $school = $teacher?->school ?? $user->school;
        $schoolId = $school?->id;
        $subjects = $teacher
            ? Subject::withoutGlobalScopes()
                ->with('schoolClass')
                ->where('teacher_id', $teacher->id)
                ->when($schoolId, function ($query) use ($schoolId) {
                    $query->where(function ($subjectQuery) use ($schoolId) {
                        $subjectQuery->where('school_id', $schoolId)
                            ->orWhereNull('school_id')
                            ->orWhereHas('schoolClass', fn ($classQuery) => $classQuery->where('school_id', $schoolId));
                    });
                })
                ->orderBy('name')
                ->get()
            : collect();
        $subjectIds = $subjects->pluck('id');

        $metrics = [
            'subjects' => $subjects->count(),
            'students' => Student::when($schoolId, fn ($query) => $query->where('school_id', $schoolId))->count(),
            'exams' => $subjectIds->isNotEmpty() ? Exam::whereIn('subject_id', $subjectIds)->count() : 0,
            'results' => $subjectIds->isNotEmpty()
                ? Result::whereHas('exam', fn ($query) => $query->whereIn('subject_id', $subjectIds))->count()
                : 0,
            'attendance' => Attendance::whereHas('student', fn ($query) => $query->when($schoolId, fn ($studentQuery) => $studentQuery->where('school_id', $schoolId)))->count(),
        ];

        $recentStudents = Student::with('schoolClass')
            ->when($schoolId, fn ($query) => $query->where('school_id', $schoolId))
            ->latest()
            ->take(8)
            ->get();

        $recentResults = Result::with(['student', 'exam'])
            ->when(
                $subjectIds->isNotEmpty(),
                fn ($query) => $query->whereHas('exam', fn ($examQuery) => $examQuery->whereIn('subject_id', $subjectIds)),
                fn ($query) => $query->whereRaw('1 = 0')
            )
            ->latest()
            ->take(8)
            ->get();

        return view('teacher.dashboard', compact('teacher', 'school', 'subjects', 'metrics', 'recentStudents', 'recentResults'));
    }
}
