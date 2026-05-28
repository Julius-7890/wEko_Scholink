@extends('layouts.app')

@section('content')

<!-- START BREADCRUMB -->
<ul class="breadcrumb">
    <li><a href="#">Dashboard</a></li>
    <li class="active">Students</li>
</ul>
<!-- END BREADCRUMB -->

<!-- PAGE CONTENT WRAPPER -->
<div class="page-content-wrap">

    <div class="row">

        <div class="col-md-12">

            <div class="panel panel-default">

                <div class="panel-heading">

                    <h3 class="panel-title">
                        Student Management
                    </h3>

                    <div class="pull-right">

                        <a href="{{ route('students.create') }}"
                           class="btn btn-success">

                            Add Student

                        </a>

                    </div>

                </div>

                <div class="panel-body">

                    @if(session('success'))

                        <div class="alert alert-success">

                            {{ session('success') }}

                        </div>

                    @endif

                    <table class="table table-bordered table-striped">

                        <thead>

                            <tr>

                                <th>ID</th>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Gender</th>
                                <th>Class</th>
                                <th>Phone</th>
                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($students as $student)

                                <tr>

                                    <td>{{ $student->id }}</td>

                                    <td>{{ $student->student_id }}</td>

                                    <td>
                                        {{ $student->first_name }}
                                        {{ $student->last_name }}
                                    </td>

                                    <td>{{ $student->gender }}</td>

                                    <td>{{ optional($student->schoolClass)->name }}</td>

                                    <td>{{ $student->phone }}</td>

                                    <td>

                                        <a href="{{ route('students.show', $student) }}"
                                           class="btn btn-info btn-xs">

                                            View

                                        </a>

                                        <a href="{{ route('students.edit', $student) }}"
                                           class="btn btn-warning btn-xs">

                                            Edit

                                        </a>

                                        <form action="{{ route('students.destroy', $student) }}"
                                              method="POST"
                                              style="display:inline-block;">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-xs">

                                                Delete

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7">

                                        No students found.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- END PAGE CONTENT WRAPPER -->

@endsection