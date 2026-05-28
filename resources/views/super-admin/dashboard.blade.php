@extends('layouts.app')

@section('content')
<div class="portal-shell">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="portal-topline">
        <div>
            <h1 class="portal-title">Super Admin Dashboard</h1>
            <p class="portal-eyebrow">System control center for schools, subscriptions, and school-admin governance.</p>
        </div>
        <div class="portal-chip"><span class="fa fa-shield"></span> wEkO_Scholink Control</div>
    </div>

    <div class="portal-grid metrics">
        <div class="portal-card metric-card"><span class="metric-icon blue fa fa-university"></span><div><div class="metric-label">Schools</div><div class="metric-value">{{ $metrics['schools'] }}</div><div class="metric-sub">{{ $metrics['active_schools'] }} active, {{ $metrics['suspended_schools'] }} suspended</div></div></div>
        <div class="portal-card metric-card"><span class="metric-icon green fa fa-user"></span><div><div class="metric-label">School Admins</div><div class="metric-value">{{ $metrics['school_admins'] }}</div><div class="metric-sub">Governance contacts</div></div></div>
        <div class="portal-card metric-card"><span class="metric-icon purple fa fa-graduation-cap"></span><div><div class="metric-label">Students</div><div class="metric-value">{{ $metrics['students'] }}</div><div class="metric-sub">Learner records</div></div></div>
        <div class="portal-card metric-card"><span class="metric-icon orange fa fa-money"></span><div><div class="metric-label">Payments</div><div class="metric-value">{{ $metrics['fee_payments'] }}</div><div class="metric-sub">Fee payment records</div></div></div>
    </div>

    <div class="portal-grid two" id="schools-panel">
        <div class="portal-card pad">
            <div class="portal-card-head">
                <h2 class="portal-card-title">List of Schools</h2>
                <a class="portal-link" data-toggle="collapse" href="#add-school-form">Add School</a>
            </div>

            <div id="add-school-form" class="collapse" style="margin-bottom:14px;">
                <form action="{{ route('super-admin.schools.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-4"><div class="form-group"><label>School Name *</label><input name="name" class="form-control" value="{{ old('name') }}" required></div></div>
                        <div class="col-md-2"><div class="form-group"><label>Alias *</label><input name="alias" class="form-control" value="{{ old('alias') }}" placeholder="AOH" required></div></div>
                        <div class="col-md-3"><div class="form-group"><label>Package *</label><select name="package" class="form-control" required>@foreach($packages as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach</select></div></div>
                        <div class="col-md-3"><div class="form-group"><label>Admin Email *</label><input name="admin_email" type="email" class="form-control" value="{{ old('admin_email') }}" required></div></div>
                    </div>
                    <div class="row">
                        <div class="col-md-3"><div class="form-group"><label>Email</label><input name="email" type="email" class="form-control" value="{{ old('email') }}"></div></div>
                        <div class="col-md-3"><div class="form-group"><label>Principal/Admin</label><input name="principal_name" class="form-control" value="{{ old('principal_name') }}"></div></div>
                        <div class="col-md-3"><div class="form-group"><label>Phone</label><input name="phone" class="form-control" value="{{ old('phone') }}"></div></div>
                        <div class="col-md-3"><div class="form-group"><label>School Logo</label><input name="logo" type="file" class="form-control" accept="image/png,image/jpeg,image/webp"></div></div>
                    </div>
                    <button class="btn btn-primary">Add School</button>
                </form>
            </div>

            <div class="table-mobile-scroll">
                <table class="portal-table">
                    <thead><tr><th>School</th><th>Package</th><th>Status</th><th>Metrics</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse($schools as $school)
                            <tr>
                                <td><strong>{{ $school->name }}</strong><br><small>{{ $school->alias }} | {{ $school->email ?: 'No email' }}</small></td>
                                <td>{{ $school->packageLabel() }}</td>
                                <td><span class="portal-badge {{ $school->status === 'active' ? 'green' : 'red' }}">{{ ucfirst($school->status) }}</span></td>
                                <td>{{ $school->classes_count }} classes, {{ $school->students_count }} students</td>
                                <td>
                                    <a class="portal-badge" href="{{ route('super-admin.schools.users', $school) }}">Users</a>
                                    <a class="portal-badge" data-toggle="collapse" href="#edit-school-{{ $school->id }}">Edit</a>
                                </td>
                            </tr>
                            <tr id="edit-school-{{ $school->id }}" class="collapse">
                                <td colspan="5">
                                    <form action="{{ route('super-admin.schools.update', $school) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PATCH')
                                        <div class="row">
                                            <div class="col-md-3"><input name="name" class="form-control" value="{{ $school->name }}" required></div>
                                            <div class="col-md-2"><input name="alias" class="form-control" value="{{ $school->alias }}" required></div>
                                            <div class="col-md-2"><select name="package" class="form-control">@foreach($packages as $value => $label)<option value="{{ $value }}" @selected($school->package === $value)>{{ $label }}</option>@endforeach</select></div>
                                            <div class="col-md-2"><select name="status" class="form-control"><option value="active" @selected($school->status === 'active')>Active</option><option value="suspended" @selected($school->status === 'suspended')>Suspended</option></select></div>
                                            <div class="col-md-3"><input name="admin_email" type="email" class="form-control" value="{{ $school->admin_email }}" required></div>
                                        </div>
                                        <div class="row" style="margin-top:10px;">
                                            <div class="col-md-3"><input name="email" type="email" class="form-control" value="{{ $school->email }}" placeholder="School email"></div>
                                            <div class="col-md-3"><input name="phone" class="form-control" value="{{ $school->phone }}" placeholder="Phone"></div>
                                            <div class="col-md-3"><input name="principal_name" class="form-control" value="{{ $school->principal_name }}" placeholder="Principal/Admin"></div>
                                            <div class="col-md-3"><input name="logo" type="file" class="form-control" accept="image/png,image/jpeg,image/webp"></div>
                                        </div>
                                        <div class="form-group" style="margin-top:10px;"><input name="address" class="form-control" value="{{ $school->address }}" placeholder="Address"></div>
                                        <div class="well well-sm">
                                            @php($schoolClassCodes = $school->classes->pluck('code')->all())
                                            @foreach($defaultClasses as $class)
                                                <label class="checkbox-inline" style="margin: 0 12px 8px 0;"><input type="checkbox" name="classes[]" value="{{ $class['code'] }}" @checked(in_array($class['code'], $schoolClassCodes, true))> {{ $class['name'] }}{{ $class['section'] ? ' '.$class['section'] : '' }}</label>
                                            @endforeach
                                        </div>
                                        <button class="btn btn-primary btn-sm">Save School</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5">No schools added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top:12px;">{{ $schools->links() }}</div>
        </div>

        <div class="portal-card pad" id="users-panel">
            <div class="portal-card-head">
                <h2 class="portal-card-title">User Governance</h2>
                <a class="portal-link" href="#users-panel">School Admins Only</a>
            </div>
            <ul class="portal-list">
                @forelse($schoolAdmins as $admin)
                    <li class="portal-list-item">
                        <div>
                            <a class="portal-list-title" href="{{ route('super-admin.schools.users', $admin->school) }}">{{ $admin->name }}</a>
                            <div class="portal-list-sub">{{ $admin->email }} | {{ $admin->login_id ?: 'Email login only' }}</div>
                            <div class="portal-list-sub">{{ optional($admin->school)->name ?: 'No school assigned' }}</div>
                        </div>
                        <a class="portal-badge" href="{{ route('super-admin.schools.users', $admin->school) }}">Open Users</a>
                    </li>
                @empty
                    <li class="portal-list-item">No school admin accounts found.</li>
                @endforelse
            </ul>
            <div style="margin-top:12px;">{{ $schoolAdmins->links() }}</div>
        </div>
    </div>

    <div class="portal-card pad" id="packages-panel" style="margin-top:14px;">
        <div class="portal-card-head">
            <h2 class="portal-card-title">System Metrics Per Package</h2>
            <a class="portal-link" href="#schools-panel">Manage Schools</a>
        </div>
        <div class="portal-grid three">
            @foreach($packages as $value => $label)
                <div class="portal-list-item" style="display:block;">
                    <div class="portal-list-title">{{ $label }} <span class="portal-badge">{{ $schoolsByPackage[$value] ?? 0 }}</span></div>
                    <div class="portal-list-sub">{{ implode(', ', $packageFeatures[$value]) }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
