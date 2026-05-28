<?php

namespace App\Http\Controllers;

use App\Models\FeePayment;
use App\Models\SchoolClass;
use App\Models\Staff;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrarDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $school = $request->user()->school;
        $schoolId = $school?->id;

        $metrics = [
            'students' => Student::where('school_id', $schoolId)->count(),
            'classes' => SchoolClass::where('school_id', $schoolId)->count(),
            'parents' => User::where('school_id', $schoolId)->where('role', User::ROLE_PARENT)->count(),
            'payments' => FeePayment::where('school_id', $schoolId)->count(),
            'staff' => Staff::where('school_id', $schoolId)->count(),
        ];

        $recentStudents = Student::with('schoolClass')
            ->where('school_id', $schoolId)
            ->latest()
            ->take(8)
            ->get();

        $recentPayments = FeePayment::with('student')
            ->where('school_id', $schoolId)
            ->latest()
            ->take(8)
            ->get();

        return view('registrar.dashboard', compact('school', 'metrics', 'recentStudents', 'recentPayments'));
    }
}
