@extends('layouts.app')

@section('content')
<div class="portal-shell">
    <div class="portal-topline">
        <div>
            <h1 class="portal-title">Welcome back, {{ auth()->user()->name }}!</h1>
            <p class="portal-eyebrow">Here is an overview of academic operations.</p>
        </div>
        <div class="portal-chip"><span class="fa fa-calendar"></span> {{ optional($school)->name ?: 'Registrar Portal' }}</div>
    </div>

    <div class="portal-grid metrics">
        <div class="portal-card metric-card"><span class="metric-icon purple fa fa-users"></span><div><div class="metric-label">Total Students</div><div class="metric-value">{{ $metrics['students'] }}</div><div class="metric-sub">Enrollment records</div></div></div>
        <div class="portal-card metric-card"><span class="metric-icon green fa fa-building"></span><div><div class="metric-label">Classes</div><div class="metric-value">{{ $metrics['classes'] }}</div><div class="metric-sub">Available sections</div></div></div>
        <div class="portal-card metric-card"><span class="metric-icon orange fa fa-money"></span><div><div class="metric-label">Payments</div><div class="metric-value">{{ $metrics['payments'] }}</div><div class="metric-sub">Finance records</div></div></div>
        <div class="portal-card metric-card"><span class="metric-icon blue fa fa-user"></span><div><div class="metric-label">Parents</div><div class="metric-value">{{ $metrics['parents'] }}</div><div class="metric-sub">Linked portals</div></div></div>
    </div>

    <div class="portal-grid two">
        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Recent Activities</h2>
                <a class="portal-link" href="{{ route('students.index') }}">View Students</a>
            </div>
            <div class="table-mobile-scroll">
                <table class="portal-table">
                    <thead><tr><th>Activity</th><th>Details</th><th>Date</th></tr></thead>
                    <tbody>
                        @forelse($recentStudents as $student)
                            <tr>
                                <td>New student admission</td>
                                <td>{{ $student->first_name }} {{ $student->last_name }} ({{ $student->student_id }})</td>
                                <td>{{ optional($student->created_at)->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3">No enrollments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Registrar Tasks</h2>
                <a class="portal-link" href="{{ route('registrar.dashboard') }}">View All</a>
            </div>
            <div class="portal-actions">
                <a class="portal-action" href="{{ route('students.create') }}"><span class="fa fa-plus"></span> Add New Student</a>
                <a class="portal-action" href="{{ route('students.index') }}"><span class="fa fa-list"></span> Student Records</a>
                <a class="portal-action" href="{{ route('fee-payments.create') }}"><span class="fa fa-money"></span> Record Payment</a>
                <a class="portal-action" href="{{ route('classes.index') }}"><span class="fa fa-building"></span> Manage Classes</a>
            </div>
        </div>
    </div>

    <div class="portal-grid two" style="margin-top:14px;">
        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Recent Payments</h2>
                <a class="portal-link" href="{{ route('fee-payments.index') }}">View Finance</a>
            </div>
            <ul class="portal-list">
                @forelse($recentPayments as $payment)
                    <li class="portal-list-item">
                        <div>
                            <div class="portal-list-title">{{ optional($payment->student)->first_name }} {{ optional($payment->student)->last_name }}</div>
                            <div class="portal-list-sub">{{ $payment->category }} | {{ $payment->status }}</div>
                        </div>
                        <span class="portal-badge green">{{ number_format((float) $payment->amount, 2) }}</span>
                    </li>
                @empty
                    <li class="portal-list-item">No payments yet.</li>
                @endforelse
            </ul>
        </div>

        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Data Summary</h2>
                <a class="portal-link" href="#">View Reports</a>
            </div>
            <div class="portal-grid three">
                <div class="portal-list-item" style="display:block;"><div class="metric-icon blue fa fa-users"></div><div class="metric-value">{{ $metrics['students'] }}</div><div class="metric-label">Students</div></div>
                <div class="portal-list-item" style="display:block;"><div class="metric-icon green fa fa-id-badge"></div><div class="metric-value">{{ $metrics['staff'] }}</div><div class="metric-label">Staff</div></div>
                <div class="portal-list-item" style="display:block;"><div class="metric-icon orange fa fa-building"></div><div class="metric-value">{{ $metrics['classes'] }}</div><div class="metric-label">Sections</div></div>
            </div>
        </div>
    </div>
</div>
@endsection
