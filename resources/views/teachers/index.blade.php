@extends('layouts.app')

@section('content')

<!-- START BREADCRUMB -->
<ul class="breadcrumb">
    <li><a href="#">Dashboard</a></li>
    <li class="active">Teachers</li>
</ul>
<!-- END BREADCRUMB -->

<!-- PAGE CONTENT WRAPPER -->
<div class="page-content-wrap">

    <div class="row">

        <div class="col-md-12">

            <div class="panel panel-default">

                <div class="panel-heading">

                    <h3 class="panel-title">
                        Teacher Management
                    </h3>

                    <div class="pull-right">

                        <a href="{{ route('teachers.create') }}"
                           class="btn btn-success">

                            Add Teacher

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
                                <th>Teacher ID</th>
                                <th>Name</th>
                                <th>Gender</th>
                                <th>Class</th>
                                <th>Phone</th>
                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($teachers as $teacher)

                                <tr>

                                    <td>{{ $teacher->id }}</td>

                                    <td>{{ $teacher->teacher_id }}</td>

                                    <td>
                                        {{ $teacher->first_name }}
                                        {{ $teacher->last_name }}
                                    </td>

                                    <td>{{ $teacher->gender }}</td>

                                    <td>{{ $teacher->Salary}}</td>

                                    <td>{{ $teacher->phone }}</td>

                                    <td>

                                        <a href="{{ route('teachers.show', $teacher) }}"
                                           class="btn btn-info btn-xs">

                                            View

                                        </a>

                                        <a href="{{ route('teachers.edit', $teacher) }}"
                                           class="btn btn-warning btn-xs">

                                            Edit

                                        </a>

                                        <form action="{{ route('teachers.destroy', $teacher) }}"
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

                                        No teachers found.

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