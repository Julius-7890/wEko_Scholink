@extends('layouts.app')

@section('content')
<div class="portal-shell">
    <div class="portal-topline">
        <div>
            <h1 class="portal-title">Good morning, {{ $student->first_name }}!</h1>
            <p class="portal-eyebrow">Here is what is happening today in your Student Portal for {{ $student->first_name }} {{ $student->last_name }}.</p>
        </div>
        <div class="portal-chip"><span class="fa fa-user"></span> {{ $student->first_name }} {{ $student->last_name }}</div>
    </div>

    <div class="portal-grid metrics">
        <div class="portal-card metric-card">
            <span class="metric-icon blue fa fa-calendar-check-o"></span>
            <div><div class="metric-label">Attendance</div><div class="metric-value">{{ $attendancePercentage }}%</div><div class="metric-sub">Present or late</div></div>
        </div>
        <div class="portal-card metric-card">
            <span class="metric-icon green fa fa-book"></span>
            <div><div class="metric-label">Subjects</div><div class="metric-value">{{ $timetable->count() }}</div><div class="metric-sub">Class subjects</div></div>
        </div>
        <div class="portal-card metric-card">
            <span class="metric-icon purple fa fa-bar-chart-o"></span>
            <div><div class="metric-label">Results</div><div class="metric-value">{{ $recentResults->count() }}</div><div class="metric-sub">Recent records</div></div>
        </div>
        <div class="portal-card metric-card">
            <span class="metric-icon orange fa fa-trophy"></span>
            <div><div class="metric-label">GPA</div><div class="metric-value">{{ optional($transcript)->gpa ?: 'N/A' }}</div><div class="metric-sub">Academic standing</div></div>
        </div>
    </div>

    <div class="portal-grid two">
        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Today’s Timetable</h2>
                <a class="portal-link" href="#">View Full Timetable</a>
            </div>
            <ul class="portal-list">
                @forelse($timetable->take(5) as $subject)
                    <li class="portal-list-item">
                        <div>
                            <div class="portal-list-title">{{ $subject->name }}</div>
                            <div class="portal-list-sub">{{ optional($subject->teacher)->first_name }} {{ optional($subject->teacher)->last_name ?: 'Teacher pending' }}</div>
                        </div>
                        <span class="portal-badge {{ $loop->first ? 'green' : '' }}">{{ $loop->first ? 'Now' : 'Upcoming' }}</span>
                    </li>
                @empty
                    <li class="portal-list-item">No class subjects assigned yet.</li>
                @endforelse
            </ul>
        </div>

        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Upcoming Assignments</h2>
                <a class="portal-link" href="#">View All</a>
            </div>
            <ul class="portal-list">
                @forelse($recentResults->take(4) as $result)
                    <li class="portal-list-item">
                        <div>
                            <div class="portal-list-title">{{ optional($result->exam)->name ?: 'Assessment' }}</div>
                            <div class="portal-list-sub">{{ optional(optional($result->exam)->subject)->name ?: 'Subject pending' }}</div>
                        </div>
                        <span class="portal-badge green">{{ $result->grade ?: $result->marks_obtained }}</span>
                    </li>
                @empty
                    <li class="portal-list-item">
                        <div>
                            <div class="portal-list-title">No pending academic records</div>
                            <div class="portal-list-sub">Assignments and grades will appear here.</div>
                        </div>
                        <span class="portal-badge">Clear</span>
                    </li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="portal-grid two" style="margin-top:14px;">
        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Recent Results</h2>
                <a class="portal-link" href="#">View All</a>
            </div>
            <div class="table-mobile-scroll">
                <table class="portal-table">
                    <thead><tr><th>Exam</th><th>Subject</th><th>Score</th><th>Grade</th></tr></thead>
                    <tbody>
                        @forelse($recentResults as $result)
                            <tr>
                                <td>{{ optional($result->exam)->name }}</td>
                                <td>{{ optional(optional($result->exam)->subject)->name }}</td>
                                <td>{{ $result->marks_obtained }}</td>
                                <td><span class="portal-badge green">{{ $result->grade ?: 'N/A' }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4">No result records yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Fees & Academic Standing</h2>
                <a class="portal-link" href="{{ route('fee-payments.index') }}">View Details</a>
            </div>
            <ul class="portal-list">
                <li class="portal-list-item"><div><div class="portal-list-title">Fees Paid</div><div class="portal-list-sub">Recorded payments</div></div><span class="portal-badge green">{{ number_format((float) $totalFeesPaid, 2) }}</span></li>
                <li class="portal-list-item"><div><div class="portal-list-title">Pending Fees</div><div class="portal-list-sub">Outstanding balance</div></div><span class="portal-badge orange">{{ number_format((float) $totalFeesDue, 2) }}</span></li>
                <li class="portal-list-item"><div><div class="portal-list-title">Academic Year</div><div class="portal-list-sub">{{ optional($currentAcademicYear)->name ?: 'Not set' }}</div></div><span class="portal-badge">{{ optional($transcript)->promotion_status ? ucfirst($transcript->promotion_status) : 'N/A' }}</span></li>
            </ul>
        </div>
    </div>

    <div class="portal-card pad" style="margin-top:14px;">
        <div class="portal-card-head">
            <h2 class="portal-card-title">Recent Announcements</h2>
            <a class="portal-link" href="#">View All</a>
        </div>
        <ul class="portal-list">
            <li class="portal-list-item"><div><div class="portal-list-title">Summer Vacation Notice</div><div class="portal-list-sub">School updates will appear here when announcements are added.</div></div><span class="portal-badge">New</span></li>
        </ul>
    </div>
</div>
@endsection
