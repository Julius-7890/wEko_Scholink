<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParentDashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = auth()->user();
        $parent = $user->parentProfile()->with([
            'students.schoolClass',
            'students.results.exam.subject',
            'students.attendances',
            'students.feePayments',
            'school',
        ])->first();

        if (! $parent) {
            return redirect('/dashboard')->with('error', 'Parent profile not found');
        }

        $school = $parent->school;
        $students = $parent->students()->with([
            'schoolClass',
            'results.exam.subject',
            'results.term',
            'attendances',
            'feePayments',
        ])->get();

        // Get current academic year
        $currentAcademicYear = $school->academicYears()
            ->where('is_current', true)
            ->first();

        // Build dashboard data for each child
        $childrenData = $students->map(function ($student) use ($currentAcademicYear) {
            $totalAttendances = $student->attendances()->count();
            $presentCount = $student->attendances()->whereIn('status', ['Present', 'Late'])->count();
            $attendancePercentage = $totalAttendances > 0 ? round(($presentCount / $totalAttendances) * 100, 2) : 0;

            $recentResults = $student->results()
                ->with(['exam.subject', 'term', 'gradingScale'])
                ->latest('created_at')
                ->limit(5)
                ->get();

            $feePayments = $student->feePayments()
                ->selectRaw('status, COUNT(*) as count, SUM(amount) as total')
                ->groupBy('status')
                ->get()
                ->mapWithKeys(fn($item) => [$item->status => $item->total])
                ->toArray();

            $totalFeesDue = $feePayments['Pending'] ?? 0;
            $totalFeesPaid = $feePayments['Paid'] ?? 0;

            $transcript = $student->transcripts()
                ->where('academic_year_id', $currentAcademicYear?->id)
                ->first();

            return [
                'student' => $student,
                'attendancePercentage' => $attendancePercentage,
                'recentResults' => $recentResults,
                'totalFeesDue' => $totalFeesDue,
                'totalFeesPaid' => $totalFeesPaid,
                'transcript' => $transcript,
            ];
        });

        return view('parent-dashboard.index', compact(
            'parent',
            'students',
            'childrenData',
            'school',
            'currentAcademicYear'
        ));
    }
}
