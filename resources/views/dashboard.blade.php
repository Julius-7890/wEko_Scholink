@extends('layouts.app')

@section('content')

<!-- START BREADCRUMB -->
<ul class="breadcrumb">
    <li><a href="#">Home</a></li>
    <li class="active">Dashboard</li>
</ul>
<!-- END BREADCRUMB -->

<!-- PAGE CONTENT WRAPPER -->
<div class="page-content-wrap">

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-body" style="display:flex;align-items:center;gap:15px;">
                    <img src="{{ optional($school)->logo ? asset('storage/'.$school->logo) : asset('assets/img/weko-scholink-logo.png') }}" alt="School logo" style="width:58px;height:58px;object-fit:contain;border-radius:4px;background:#fff;">
                    <div>
                        <h2 class="page-title" style="margin:0;">{{ optional($school)->name ?: 'School Dashboard' }}</h2>
                        <p style="margin:4px 0 0;">wEkO_Scholink</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-md-3">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="text-center">
                        <h3 class="text-primary" style="font-size: 36px; margin: 0;">{{ $totalSubjects }}</h3>
                        <p style="margin-top: 10px; font-size: 16px;">Subjects</p>
                        <a href="{{ route('subjects.index') }}" class="btn btn-primary btn-sm">View Subjects</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="text-center">
                        <h3 class="text-success" style="font-size: 36px; margin: 0;">{{ $totalAttendances }}</h3>
                        <p style="margin-top: 10px; font-size: 16px;">Attendance Records</p>
                        <a href="{{ route('attendances.index') }}" class="btn btn-success btn-sm">View Attendance</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="text-center">
                        <h3 class="text-info" style="font-size: 36px; margin: 0;">{{ $totalExams }}</h3>
                        <p style="margin-top: 10px; font-size: 16px;">Exams</p>
                        <a href="{{ route('exams.index') }}" class="btn btn-info btn-sm">View Exams</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="text-center">
                        <h3 class="text-warning" style="font-size: 36px; margin: 0;">{{ $totalFeePayments }}</h3>
                        <p style="margin-top: 10px; font-size: 16px;">Fee Payments</p>
                        <a href="{{ route('fee-payments.index') }}" class="btn btn-warning btn-sm">View Finance</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Statistics Cards -->
    <div class="row">

        <!-- Total Students Card -->
        <div class="col-md-3">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="text-center">
                        <h3 class="text-primary" style="font-size: 48px; margin: 0;">{{ $totalStudents }}</h3>
                        <p style="margin-top: 10px; font-size: 16px;">Total Students</p>
                        <a href="{{ route('students.index') }}" class="btn btn-primary btn-sm">View Students</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Teachers Card -->
        <div class="col-md-3">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="text-center">
                        <h3 class="text-success" style="font-size: 48px; margin: 0;">{{ $totalTeachers }}</h3>
                        <p style="margin-top: 10px; font-size: 16px;">Total Teachers</p>
                        <a href="{{ route('teachers.index') }}" class="btn btn-success btn-sm">View Teachers</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Classes Card -->
        <div class="col-md-3">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="text-center">
                        <h3 class="text-info" style="font-size: 48px; margin: 0;">{{ $totalClasses }}</h3>
                        <p style="margin-top: 10px; font-size: 16px;">Total Classes</p>
                        <a href="{{ route('classes.index') }}" class="btn btn-info btn-sm">View Classes</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Average Class Size Card -->
        <div class="col-md-3">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="text-center">
                        <h3 class="text-warning" style="font-size: 48px; margin: 0;">{{ $avgClassSize }}</h3>
                        <p style="margin-top: 10px; font-size: 16px;">Avg Class Capacity</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Recent Data Section -->
    <div class="row" style="margin-top: 30px;">

        <!-- Recent Students -->
        <div class="col-md-4">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Recent Students</h3>
                </div>
                <div class="panel-body">
                    @if($recentStudents->count() > 0)
                    <ul class="list-group">
                        @foreach($recentStudents as $student)
                        <li class="list-group-item">
                            <strong>{{ $student->first_name }} {{ $student->last_name }}</strong>
                            <br>
                            <small class="text-muted">ID: {{ $student->student_id }}</small>
                        </li>
                        @endforeach
                    </ul>
                    @else
                    <p class="text-muted">No students yet</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Teachers -->
        <div class="col-md-4">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Recent Teachers</h3>
                </div>
                <div class="panel-body">
                    @if($recentTeachers->count() > 0)
                    <ul class="list-group">
                        @foreach($recentTeachers as $teacher)
                        <li class="list-group-item">
                            <strong>{{ $teacher->first_name }} {{ $teacher->last_name }}</strong>
                            <br>
                            <small class="text-muted">{{ $teacher->subject_specialty }}</small>
                        </li>
                        @endforeach
                    </ul>
                    @else
                    <p class="text-muted">No teachers yet</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Classes -->
        <div class="col-md-4">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Recent Classes</h3>
                </div>
                <div class="panel-body">
                    @if($recentClasses->count() > 0)
                    <ul class="list-group">
                        @foreach($recentClasses as $class)
                        <li class="list-group-item">
                            <strong>{{ $class->name }}</strong>
                            <br>
                            <small class="text-muted">Section: {{ $class->section }} | Capacity: {{ $class->capacity }}</small>
                        </li>
                        @endforeach
                    </ul>
                    @else
                    <p class="text-muted">No classes yet</p>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <!-- Quick Actions -->
    <div class="row" style="margin-top: 30px;">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Quick Actions</h3>
                </div>
                <div class="panel-body">
                    <a href="{{ route('students.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Add New Student
                    </a>
                    <a href="{{ route('teachers.create') }}" class="btn btn-success">
                        <i class="fa fa-plus"></i> Add New Teacher
                    </a>
                    <a href="{{ route('classes.create') }}" class="btn btn-info">
                        <i class="fa fa-plus"></i> Add New Class
                    </a>
                    <a href="{{ route('subjects.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Add Subject
                    </a>
                    <a href="{{ route('attendances.create') }}" class="btn btn-success">
                        <i class="fa fa-plus"></i> Record Attendance
                    </a>
                    <a href="{{ route('exams.create') }}" class="btn btn-info">
                        <i class="fa fa-plus"></i> Add Exam
                    </a>
                    <a href="{{ route('results.create') }}" class="btn btn-warning">
                        <i class="fa fa-plus"></i> Add Result
                    </a>
                    <a href="{{ route('fee-payments.create') }}" class="btn btn-default">
                        <i class="fa fa-plus"></i> Record Payment
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- END PAGE CONTENT WRAPPER -->

@endsection
