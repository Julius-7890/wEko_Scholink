@extends('layouts.app')

@section('content')

<ul class="breadcrumb">
    <li><a href="{{ route('school-admin.staff.index') }}">Staff</a></li>
    <li class="active">Add Staff</li>
</ul>

<div class="page-content-wrap">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Add Staff Account</h3>
                </div>
                <form action="{{ route('school-admin.staff.store') }}" method="POST">
                    @csrf
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Full Name *</label>
                                    <input name="name" class="form-control" value="{{ old('name') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email *</label>
                                    <input name="email" type="email" class="form-control" value="{{ old('email') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Portal Role *</label>
                                    <select name="role" class="form-control" required>
                                        <option value="" disabled @selected(! old('role'))>Select portal role</option>
                                        @foreach($roles as $value => $label)
                                            <option value="{{ $value }}" @selected(old('role') === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Role Title</label>
                                    <input name="role_title" class="form-control" value="{{ old('role_title') }}" placeholder="Registrar, Accountant, Bursar">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Department</label>
                                    <input name="department" class="form-control" value="{{ old('department') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input name="phone" class="form-control" value="{{ old('phone') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Hire Date</label>
                                    <input name="hired_at" type="date" class="form-control" value="{{ old('hired_at') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Salary</label>
                                    <input name="salary" type="number" step="0.01" class="form-control" value="{{ old('salary') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <button class="btn btn-primary">Create Staff Portal</button>
                        <a href="{{ route('school-admin.staff.index') }}" class="btn btn-default">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
