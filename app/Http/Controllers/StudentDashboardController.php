<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = auth()->user();
        $student = $user->student()->with([
            'schoolClass',
            'parents',
            'results.exam.subject',
            'results.term',
            'attendances',
            'feePayments',
            'school',
        ])->first();

        if (! $student) {
            return redirect('/dashboard')->with('error', 'Student profile not found');
        }

        // Calculate attendance percentage
        $totalAttendances = $student->attendances()->count();
        $presentCount = $student->attendances()->whereIn('status', ['Present', 'Late'])->count();
        $attendancePercentage = $totalAttendances > 0 ? round(($presentCount / $totalAttendances) * 100, 2) : 0;

        // Get latest results
        $recentResults = $student->results()
            ->with(['exam.subject', 'term', 'gradingScale'])
            ->latest('created_at')
            ->limit(10)
            ->get();

        // Get fee payment status
        $feeStatus = $student->feePayments()
            ->selectRaw('status, COUNT(*) as count, SUM(amount) as total')
            ->groupBy('status')
            ->get()
            ->mapWithKeys(fn($item) => [$item->status => $item->total])
            ->toArray();

        $totalFeesDue = $feeStatus['Pending'] ?? 0;
        $totalFeesPaid = $feeStatus['Paid'] ?? 0;

        // Get timetable (classes by school class)
        $timetable = $student->schoolClass?->subjects()->with('teacher')->get() ?? collect();

        // Get current academic year
        $currentAcademicYear = $student->school->academicYears()
            ->where('is_current', true)
            ->first();

        // Get transcript for current year
        $transcript = $student->transcripts()
            ->where('academic_year_id', $currentAcademicYear?->id)
            ->first();

        return view('student-dashboard.index', compact(
            'student',
            'attendancePercentage',
            'recentResults',
            'feeStatus',
            'totalFeesDue',
            'totalFeesPaid',
            'timetable',
            'currentAcademicYear',
            'transcript'
        ));
    }
}
