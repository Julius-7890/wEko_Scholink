@extends('layouts.app')

@section('content')
@php
    $teacherName = $teacher ? trim($teacher->first_name.' '.$teacher->last_name) : auth()->user()->name;
    $avgPerformance = $recentResults->count() ? round($recentResults->avg('marks_obtained')) : 0;
@endphp

<div class="portal-shell">
    <div class="portal-topline">
        <div>
            <h1 class="portal-title">Welcome back, {{ $teacherName }}!</h1>
            <p class="portal-eyebrow">Here is an overview of your classes today.</p>
        </div>
        <div class="portal-chip"><span class="fa fa-calendar"></span> {{ optional($school)->name ?: 'Teacher Portal' }}</div>
    </div>

    <div class="portal-grid metrics">
        <div class="portal-card metric-card">
            <span class="metric-icon blue fa fa-book"></span>
            <div><div class="metric-label">Subjects</div><div class="metric-value">{{ $metrics['subjects'] }}</div><div class="metric-sub">Assigned courses</div></div>
        </div>
        <div class="portal-card metric-card">
            <span class="metric-icon green fa fa-users"></span>
            <div><div class="metric-label">Students</div><div class="metric-value">{{ $metrics['students'] }}</div><div class="metric-sub">In your school</div></div>
        </div>
        <div class="portal-card metric-card">
            <span class="metric-icon purple fa fa-pencil"></span>
            <div><div class="metric-label">Exams</div><div class="metric-value">{{ $metrics['exams'] }}</div><div class="metric-sub">For assigned subjects</div></div>
        </div>
        <div class="portal-card metric-card">
            <span class="metric-icon orange fa fa-line-chart"></span>
            <div><div class="metric-label">Class Avg.</div><div class="metric-value">{{ $avgPerformance }}%</div><div class="metric-sub">Recent performance</div></div>
        </div>
    </div>

    <div class="portal-grid two">
        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">My Classes Overview</h2>
                <a class="portal-link" href="{{ route('classes.index') }}">View All Classes</a>
            </div>
            <div class="portal-grid three">
                @forelse($subjects->take(6) as $subject)
                    <div class="portal-list-item" style="display:block;">
                        <div class="metric-icon {{ $loop->iteration % 3 === 0 ? 'orange' : ($loop->iteration % 2 === 0 ? 'green' : 'purple') }} fa fa-users" style="margin-bottom:12px;"></div>
                        <div class="portal-list-title">{{ $subject->name }}</div>
                        <div class="portal-list-sub">{{ optional($subject->schoolClass)->name }}{{ optional($subject->schoolClass)->section ? ' - '.$subject->schoolClass->section : '' }}</div>
                        <div class="portal-progress" style="margin-top:12px;"><span style="width:{{ min(100, 65 + ($loop->iteration * 5)) }}%"></span></div>
                        <div class="portal-list-sub">Attendance {{ min(100, 65 + ($loop->iteration * 5)) }}%</div>
                    </div>
                @empty
                    <div class="portal-list-item">No assigned subjects yet.</div>
                @endforelse
            </div>
        </div>

        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Quick Actions</h2>
                <a class="portal-link" href="{{ route('teacher.dashboard') }}">Today</a>
            </div>
            <div class="portal-actions">
                <a class="portal-action" href="{{ route('attendances.index') }}"><span class="fa fa-check-square-o"></span> Take Attendance</a>
                <a class="portal-action" href="{{ route('exams.index') }}"><span class="fa fa-pencil"></span> Create Exam</a>
                <a class="portal-action" href="{{ route('results.index') }}"><span class="fa fa-bar-chart-o"></span> Grade Results</a>
                <a class="portal-action" href="{{ route('students.index') }}"><span class="fa fa-users"></span> View Students</a>
            </div>
        </div>
    </div>

    <div class="portal-grid two" style="margin-top:14px;">
        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Recent Results</h2>
                <a class="portal-link" href="{{ route('results.index') }}">View Report</a>
            </div>
            <div class="table-mobile-scroll">
                <table class="portal-table">
                    <thead><tr><th>Student</th><th>Exam</th><th>Grade</th></tr></thead>
                    <tbody>
                        @forelse($recentResults as $result)
                            <tr>
                                <td>{{ optional($result->student)->first_name }} {{ optional($result->student)->last_name }}</td>
                                <td>{{ optional($result->exam)->name }}</td>
                                <td><span class="portal-badge green">{{ $result->grade ?: 'N/A' }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3">No result records yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Recent Students</h2>
                <a class="portal-link" href="{{ route('students.index') }}">View All</a>
            </div>
            <ul class="portal-list">
                @forelse($recentStudents->take(6) as $student)
                    <li class="portal-list-item">
                        <div>
                            <div class="portal-list-title">{{ $student->first_name }} {{ $student->last_name }}</div>
                            <div class="portal-list-sub">{{ $student->student_id }} | {{ optional($student->schoolClass)->name }} {{ optional($student->schoolClass)->section }}</div>
                        </div>
                        <a class="portal-badge" href="{{ route('students.grade-sheet', $student) }}">Grade Sheet</a>
                    </li>
                @empty
                    <li class="portal-list-item">No students found.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
