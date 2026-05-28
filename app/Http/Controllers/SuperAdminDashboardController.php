<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Exam;
use App\Models\FeePayment;
use App\Models\Result;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\View\View;

class SuperAdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $metrics = [
            'users' => User::count(),
            'school_admins' => User::where('role', User::ROLE_ADMIN)->whereNotNull('school_id')->count(),
            'schools' => School::count(),
            'active_schools' => School::where('status', School::STATUS_ACTIVE)->count(),
            'suspended_schools' => School::where('status', School::STATUS_SUSPENDED)->count(),
            'students' => Student::count(),
            'teachers' => Teacher::count(),
            'classes' => SchoolClass::count(),
            'subjects' => Subject::count(),
            'attendances' => Attendance::count(),
            'exams' => Exam::count(),
            'results' => Result::count(),
            'fee_payments' => FeePayment::count(),
        ];

        $usersByRole = User::query()
            ->selectRaw('role, count(*) as total')
            ->groupBy('role')
            ->orderBy('role')
            ->pluck('total', 'role');

        $schoolAdmins = User::with('school')
            ->where('role', User::ROLE_ADMIN)
            ->whereNotNull('school_id')
            ->orderBy('name')
            ->paginate(8, ['*'], 'admins');
        $schools = School::withCount(['classes', 'students', 'teachers', 'parents'])
            ->latest()
            ->paginate(12, ['*'], 'schools');

        $schoolsByPackage = School::query()
            ->selectRaw('package, count(*) as total')
            ->groupBy('package')
            ->pluck('total', 'package');

        return view('super-admin.dashboard', [
            'metrics' => $metrics,
            'usersByRole' => $usersByRole,
            'schoolAdmins' => $schoolAdmins,
            'roles' => User::ROLES,
            'schools' => $schools,
            'packages' => School::PACKAGES,
            'packageFeatures' => School::PACKAGE_FEATURES,
            'schoolsByPackage' => $schoolsByPackage,
            'defaultClasses' => School::defaultClassOptions(),
        ]);
    }
}
