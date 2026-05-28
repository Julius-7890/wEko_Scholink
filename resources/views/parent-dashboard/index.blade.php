@extends('layouts.app')

@section('content')
@php
    $primaryChild = $students->first();
    $avgAttendance = $childrenData->count() ? round($childrenData->avg('attendancePercentage')) : 0;
    $totalPaid = $childrenData->sum('totalFeesPaid');
    $totalDue = $childrenData->sum('totalFeesDue');
@endphp

<div class="portal-shell">
    <div class="portal-topline">
        <div>
            <h1 class="portal-title">Good morning, {{ $parent->name }}!</h1>
            <p class="portal-eyebrow">Here is what is happening with your children today in the Parent Portal.</p>
        </div>
        <div class="portal-chip"><span class="fa fa-user"></span> {{ optional($primaryChild)->first_name ?: 'Select Child' }} {{ optional($primaryChild)->last_name }}</div>
    </div>

    <div class="portal-grid metrics">
        <div class="portal-card metric-card"><span class="metric-icon green fa fa-check-square-o"></span><div><div class="metric-label">Attendance</div><div class="metric-value">{{ $avgAttendance }}%</div><div class="metric-sub">Average this term</div></div></div>
        <div class="portal-card metric-card"><span class="metric-icon blue fa fa-users"></span><div><div class="metric-label">Children</div><div class="metric-value">{{ $students->count() }}</div><div class="metric-sub">Linked students</div></div></div>
        <div class="portal-card metric-card"><span class="metric-icon purple fa fa-money"></span><div><div class="metric-label">Pending Fees</div><div class="metric-value">{{ number_format((float) $totalDue, 2) }}</div><div class="metric-sub">Outstanding balance</div></div></div>
        <div class="portal-card metric-card"><span class="metric-icon orange fa fa-calendar"></span><div><div class="metric-label">Academic Year</div><div class="metric-value" style="font-size:20px;">{{ optional($currentAcademicYear)->name ?: 'N/A' }}</div><div class="metric-sub">Current session</div></div></div>
    </div>

    <div class="portal-grid two">
        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">My Children</h2>
                <a class="portal-link" href="#">View Details</a>
            </div>
            <ul class="portal-list">
                @forelse($childrenData as $child)
                    @php($student = $child['student'])
                    <li class="portal-list-item">
                        <div>
                            <div class="portal-list-title">{{ $student->first_name }} {{ $student->last_name }}</div>
                            <div class="portal-list-sub">{{ optional($student->schoolClass)->name }} {{ optional($student->schoolClass)->section }} | GPA {{ optional($child['transcript'])->gpa ?: 'N/A' }}</div>
                            <div class="portal-progress" style="margin-top:8px;"><span style="width:{{ $child['attendancePercentage'] }}%"></span></div>
                        </div>
                        <span class="portal-badge green">{{ $child['attendancePercentage'] }}%</span>
                    </li>
                @empty
                    <li class="portal-list-item">No students are linked to this parent portal yet.</li>
                @endforelse
            </ul>
        </div>

        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Fee Overview</h2>
                <a class="portal-link" href="{{ route('fee-payments.index') }}">View Statement</a>
            </div>
            <ul class="portal-list">
                <li class="portal-list-item"><div><div class="portal-list-title">Paid</div><div class="portal-list-sub">Total recorded payments</div></div><span class="portal-badge green">{{ number_format((float) $totalPaid, 2) }}</span></li>
                <li class="portal-list-item"><div><div class="portal-list-title">Pending</div><div class="portal-list-sub">Outstanding fees</div></div><span class="portal-badge red">{{ number_format((float) $totalDue, 2) }}</span></li>
                <li class="portal-list-item"><div><div class="portal-list-title">School</div><div class="portal-list-sub">{{ optional($school)->name ?: 'Parent Portal' }}</div></div><span class="portal-badge">Active</span></li>
            </ul>
        </div>
    </div>

    <div class="portal-grid two" style="margin-top:14px;">
        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Academic Overview</h2>
                <a class="portal-link" href="#">View Report</a>
            </div>
            <div class="table-mobile-scroll">
                <table class="portal-table">
                    <thead><tr><th>Student</th><th>Exam</th><th>Subject</th><th>Grade</th></tr></thead>
                    <tbody>
                        @forelse($childrenData as $child)
                            @forelse($child['recentResults']->take(3) as $result)
                                <tr>
                                    <td>{{ $child['student']->first_name }}</td>
                                    <td>{{ optional($result->exam)->name }}</td>
                                    <td>{{ optional(optional($result->exam)->subject)->name }}</td>
                                    <td><span class="portal-badge green">{{ $result->grade ?: 'N/A' }}</span></td>
                                </tr>
                            @empty
                                <tr><td>{{ $child['student']->first_name }}</td><td colspan="3">No result records yet.</td></tr>
                            @endforelse
                        @empty
                            <tr><td colspan="4">No academic records yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Quick Links</h2>
                <a class="portal-link" href="#">Need Help?</a>
            </div>
            <div class="portal-actions">
                <a class="portal-action" href="#"><span class="fa fa-book"></span> Study Materials</a>
                <a class="portal-action" href="#"><span class="fa fa-envelope-o"></span> Messages</a>
                <a class="portal-action" href="{{ route('fee-payments.index') }}"><span class="fa fa-credit-card"></span> Make Payment</a>
                <a class="portal-action" href="#"><span class="fa fa-headphones"></span> Contact Support</a>
            </div>
        </div>
    </div>
</div>
@endsection
