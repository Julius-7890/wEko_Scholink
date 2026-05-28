<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Result;
use App\Models\FeePayment;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()?->isSuperAdmin()) {
            return redirect()->route('super-admin.dashboard');
        }

        if (auth()->user()?->hasRole(\App\Models\User::ROLE_TEACHER)) {
            return redirect()->route('teacher.dashboard');
        }

        if (auth()->user()?->hasRole(\App\Models\User::ROLE_REGISTRAR)) {
            return redirect()->route('registrar.dashboard');
        }

        $school = auth()->user()?->school;
        $schoolId = $school?->id;

        $totalStudents = Student::when($schoolId, fn($query) => $query->where('school_id', $schoolId))->count();
        $totalTeachers = Teacher::when($schoolId, fn($query) => $query->where('school_id', $schoolId))->count();
        $totalClasses = SchoolClass::when($schoolId, fn($query) => $query->where('school_id', $schoolId))->count();
        $totalSubjects = Subject::count();
        $totalAttendances = Attendance::count();
        $totalExams = Exam::count();
        $totalResults = Result::count();
        $totalFeePayments = FeePayment::count();

        $recentStudents = Student::when($schoolId, fn($query) => $query->where('school_id', $schoolId))->latest()->take(5)->get();
        $recentTeachers = Teacher::when($schoolId, fn($query) => $query->where('school_id', $schoolId))->latest()->take(5)->get();
        $recentClasses = SchoolClass::when($schoolId, fn($query) => $query->where('school_id', $schoolId))->latest()->take(5)->get();

        $classCapacity = SchoolClass::when($schoolId, fn($query) => $query->where('school_id', $schoolId))->sum('capacity');
        $avgClassSize = $totalClasses > 0 ? round($classCapacity / $totalClasses) : 0;

        return view('dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'totalSubjects',
            'totalAttendances',
            'totalExams',
            'totalResults',
            'totalFeePayments',
            'recentStudents',
            'recentTeachers',
            'recentClasses',
            'avgClassSize',
            'school'
        ));
    }
}
