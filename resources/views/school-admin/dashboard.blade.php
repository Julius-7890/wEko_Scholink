@extends('layouts.app')

@section('content')
<div class="portal-shell">
    <div class="portal-topline">
        <div>
            <h1 class="portal-title">{{ $school->name }}</h1>
            <p class="portal-eyebrow">School Administration dashboard for enrollment, staff, classes, and portal accounts.</p>
        </div>
        <div class="portal-chip"><span class="fa fa-university"></span> {{ $school->alias ?: 'School Admin' }}</div>
    </div>

    <div class="portal-grid metrics">
        <div class="portal-card metric-card"><span class="metric-icon blue fa fa-users"></span><div><div class="metric-label">Students</div><div class="metric-value">{{ $studentCount }}</div><div class="metric-sub">Learner records</div></div></div>
        <div class="portal-card metric-card"><span class="metric-icon green fa fa-user"></span><div><div class="metric-label">Teachers</div><div class="metric-value">{{ $teacherCount }}</div><div class="metric-sub">Teaching staff</div></div></div>
        <div class="portal-card metric-card"><span class="metric-icon orange fa fa-building"></span><div><div class="metric-label">Classes</div><div class="metric-value">{{ $totalClasses }}</div><div class="metric-sub">Sections</div></div></div>
        <div class="portal-card metric-card"><span class="metric-icon purple fa fa-key"></span><div><div class="metric-label">Users</div><div class="metric-value">{{ $userCount }}</div><div class="metric-sub">Portal accounts</div></div></div>
    </div>

    <div class="portal-grid two">
        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Administration</h2>
                <a class="portal-link" href="{{ route('school-admin.users.index') }}">View Accounts</a>
            </div>
            <div class="portal-actions">
                <a class="portal-action" href="{{ route('school-admin.staff.index') }}"><span class="fa fa-id-badge"></span> Staff & Roles</a>
                <a class="portal-action" href="{{ route('school-admin.users.index') }}"><span class="fa fa-users"></span> User Accounts</a>
                <a class="portal-action" href="{{ route('students.create') }}"><span class="fa fa-plus"></span> Enroll Student</a>
                <a class="portal-action" href="{{ route('classes.index') }}"><span class="fa fa-building"></span> Manage Classes</a>
                <a class="portal-action" href="{{ route('subjects.index') }}"><span class="fa fa-book"></span> Subjects</a>
                <a class="portal-action" href="{{ route('fee-payments.index') }}"><span class="fa fa-money"></span> Finance Records</a>
            </div>
        </div>

        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">Recent Portal Users</h2>
                <a class="portal-link" href="{{ route('school-admin.users.index') }}">View All</a>
            </div>
            <ul class="portal-list">
                @forelse($recentUsers as $user)
                    <li class="portal-list-item">
                        <div>
                            <div class="portal-list-title">{{ $user->name }}</div>
                            <div class="portal-list-sub">{{ $user->roleLabel() }} | {{ $user->login_id ?: $user->email }}</div>
                        </div>
                        <span class="portal-badge {{ $user->is_active ? 'green' : 'red' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span>
                    </li>
                @empty
                    <li class="portal-list-item">No users found.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="portal-card pad" style="margin-top:14px;">
        <div class="portal-card-head">
            <h2 class="portal-card-title">School Operations Summary</h2>
            <a class="portal-link" href="{{ route('dashboard') }}">Refresh</a>
        </div>
        <div class="portal-grid three">
            <div class="portal-list-item" style="display:block;"><div class="metric-icon blue fa fa-graduation-cap"></div><div class="metric-value">{{ $studentCount }}</div><div class="metric-label">Students enrolled</div></div>
            <div class="portal-list-item" style="display:block;"><div class="metric-icon green fa fa-users"></div><div class="metric-value">{{ $teacherCount }}</div><div class="metric-label">Teachers assigned</div></div>
            <div class="portal-list-item" style="display:block;"><div class="metric-icon orange fa fa-building"></div><div class="metric-value">{{ $totalClasses }}</div><div class="metric-label">Class sections</div></div>
        </div>
    </div>
</div>
@endsection
