@extends('layouts.app')

@section('content')
<div class="portal-shell">
    <div class="portal-topline">
        <div>
            <h1 class="portal-title">{{ $school->name }} Users</h1>
            <p class="portal-eyebrow">Full user list for this school, opened from User Governance.</p>
        </div>
        <a class="portal-chip" href="{{ route('super-admin.dashboard') }}#users-panel"><span class="fa fa-arrow-left"></span> Back to Governance</a>
    </div>

    <div class="portal-card pad">
        <div class="portal-card-head">
            <h2 class="portal-card-title">All Users</h2>
            <a class="portal-link" href="{{ route('super-admin.dashboard') }}#users-panel">School Admins</a>
        </div>
        <div class="table-mobile-scroll">
            <table class="portal-table">
                <thead><tr><th>Name</th><th>Email / Login ID</th><th>Role</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}<br><small>{{ $user->login_id ?: 'Email login only' }}</small></td>
                            <td>{{ $user->roleLabel() }}</td>
                            <td><span class="portal-badge {{ $user->is_active ? 'green' : 'red' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No users found for this school.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:12px;">{{ $users->links() }}</div>
    </div>
</div>
@endsection
