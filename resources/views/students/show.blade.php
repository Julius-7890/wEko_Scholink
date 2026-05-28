@extends('layouts.app')

@section('content')

<!-- START BREADCRUMB -->
<ul class="breadcrumb">
    <li><a href="#">Dashboard</a></li>
    <li><a href="{{ route('students.index') }}">Students</a></li>
    <li class="active">Student Details</li>
</ul>
<!-- END BREADCRUMB -->

<div class="page-content-wrap">

    <div class="row">

        <div class="col-md-12">

            <div class="panel panel-default">

                <div class="panel-heading">

                    <h3 class="panel-title">

                        Student Profile

                    </h3>

                </div>

                <div class="panel-body">

                    <div class="row">

                        <div class="col-md-3">

                            <div class="text-center">

                                <img src="{{ $student->photo ? asset('storage/'.$student->photo) : asset('assets/img/users/default-user.png') }}"
                                     class="img-responsive img-thumbnail"
                                     style="max-height:200px; margin:auto;">

                            </div>

                        </div>

                        <div class="col-md-9">

                            <table class="table table-bordered">

                                <tr>
                                    <th>School</th>
                                    <td>{{ optional($student->school)->name ?: 'Not assigned' }}</td>
                                </tr>

                                <tr>
                                    <th>Student ID</th>
                                    <td>{{ $student->student_id }}</td>
                                </tr>

                                <tr>
                                    <th>Portal Login ID</th>
                                    <td>{{ optional($student->user)->login_id ?: 'Not created' }}</td>
                                </tr>

                                <tr>
                                    <th>Full Name</th>
                                    <td>
                                        {{ $student->first_name }}
                                        {{ $student->last_name }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Gender</th>
                                    <td>{{ $student->gender }}</td>
                                </tr>

                                <tr>
                                    <th>Date of Birth</th>
                                    <td>{{ $student->date_of_birth }}</td>
                                </tr>

                                <tr>
                                    <th>Email</th>
                                    <td>{{ $student->email }}</td>
                                </tr>

                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $student->phone }}</td>
                                </tr>

                                <tr>
                                    <th>Address</th>
                                    <td>{{ $student->address }}</td>
                                </tr>

                                <tr>
                                    <th>Class</th>
                                    <td>{{ optional($student->schoolClass)->name }}{{ optional($student->schoolClass)->section ? ' - '.$student->schoolClass->section : '' }}</td>
                                </tr>

                                <tr>
                                    <th>Guardian Name</th>
                                    <td>{{ $student->guardian_name }}</td>
                                </tr>

                                <tr>
                                    <th>Guardian Phone</th>
                                    <td>{{ $student->guardian_phone }}</td>
                                </tr>

                                <tr>
                                    <th>Parent Portal(s)</th>
                                    <td>
                                        @forelse($student->parents as $parent)
                                            <div>{{ $parent->name }} - {{ $parent->parent_id }}</div>
                                        @empty
                                            No parent portal linked.
                                        @endforelse
                                    </td>
                                </tr>

                            </table>

                            <a href="{{ route('students.edit', $student) }}"
                               class="btn btn-warning">

                                Edit Student

                            </a>

                            <a href="{{ route('students.grade-sheet', $student) }}"
                               class="btn btn-primary">

                                View / Print Grade Sheet

                            </a>

                            <a href="{{ route('students.index') }}"
                               class="btn btn-default">

                                Back

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
