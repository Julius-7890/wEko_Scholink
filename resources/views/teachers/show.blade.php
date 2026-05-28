@extends('layouts.app')

@section('content')

<!-- START BREADCRUMB -->
<ul class="breadcrumb">
    <li><a href="#">Dashboard</a></li>
    <li><a href="{{ route('teachers.index') }}">Teachers</a></li>
    <li class="active">Teacher Details</li>
</ul>
<!-- END BREADCRUMB -->

<div class="page-content-wrap">

    <div class="row">

        <div class="col-md-12">

            <div class="panel panel-default">

                <div class="panel-heading">

                    <h3 class="panel-title">

                        Teacher Profile

                    </h3>

                </div>

                <div class="panel-body">

                    <div class="row">

                        <div class="col-md-3">

                            <div class="text-center">

                                <img src="{{ $teacher->photo ? asset('storage/'.$teacher->photo) : asset('assets/img/users/default-user.png') }}"
                                     class="img-responsive img-thumbnail"
                                     style="max-height:200px; margin:auto;">

                            </div>

                        </div>

                        <div class="col-md-9">

                            <table class="table table-bordered">

                                <tr>
                                    <th>Teacher ID</th>
                                    <td>{{ $teacher->teacher_id }}</td>
                                </tr>

                                <tr>
                                    <th>Full Name</th>
                                    <td>
                                        {{ $teacher->first_name }}
                                        {{ $teacher->last_name }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Gender</th>
                                    <td>{{ $teacher->gender }}</td>
                                </tr>

                                <tr>
                                    <th>Email</th>
                                    <td>{{ $teacher->email }}</td>
                                </tr>

                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $teacher->phone }}</td>
                                </tr>

                                <tr>
                                    <th>Address</th>
                                    <td>{{ $teacher->address }}</td>
                                </tr>

                                <tr>
                                    <th>Salary</th>
                                    <td>{{ $teacher->salary}}</td>
                                </tr>

                                <tr>
                                    <th>qualification</th>
                                    <td>{{ $teacher->qualification }}</td>
                                </tr>

                                <tr>
                                    <th>Subject Specialty</th>
                                    <td>{{ $teacher->subject_specialty }}</td>
                                </tr>

                            </table>

                            <a href="{{ route('teachers.edit', $teacher) }}"
                               class="btn btn-warning">

                                Edit Teacher

                            </a>

                            <a href="{{ route('teachers.index') }}"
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
