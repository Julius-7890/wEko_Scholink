@extends('layouts.app')

@section('content')

<ul class="breadcrumb">
    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="active">Staff</li>
</ul>

<div class="page-content-wrap">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">{{ $school->name }} Staff</h3>
                    <ul class="panel-controls">
                        <li><a href="{{ route('school-admin.staff.create') }}"><span class="fa fa-plus"></span></a></li>
                    </ul>
                </div>
                <div class="panel-body panel-body-table">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Staff</th>
                                    <th>Role</th>
                                    <th>Department</th>
                                    <th>Login ID</th>
                                    <th>Payroll</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($staff as $member)
                                    <tr>
                                        <td>
                                            <strong>{{ $member->name }}</strong><br>
                                            <small>{{ $member->email ?: optional($member->user)->email }}</small>
                                        </td>
                                        <td>{{ $member->role_title ?: optional($member->user)->roleLabel() }}</td>
                                        <td>{{ $member->department ?: 'General' }}</td>
                                        <td>{{ optional($member->user)->login_id ?: $member->staff_id }}</td>
                                        <td>{{ ucfirst($member->payroll_status) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5">No staff added yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="panel-footer">{{ $staff->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
