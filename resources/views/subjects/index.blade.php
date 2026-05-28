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
                        Subject Management
                    </h3>

                    <div class="pull-right">

                        <a href="{{ route('subjects.create') }}"
                           class="btn btn-success">

                            Add Subject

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
                                <th>Code</th>
                                <th>Name</th>
                                <th>Teacher</th>
                                <th>Class</th>
                                <th>Credit</th>
                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($subjects as $subject)

                                <tr>

                                    <td>{{ $subject->id }}</td>

                                    <td>{{ $subject->code }}</td>

                                    <td>
                                        {{ $subject->name }}
                                    </td>

                                    <td>
                                        {{ optional($subject->teacher)->first_name }}
                                        {{ optional($subject->teacher)->last_name }}
                                    </td>

                                    <td>{{ optional($subject->schoolClass)->name }}{{ optional($subject->schoolClass)->section ? ' - '.$subject->schoolClass->section : '' }}</td>

                                    <td>{{ $subject->credit }}</td>

                                    <td>

                                        <a href="{{ route('subjects.show', $subject) }}"
                                           class="btn btn-info btn-xs">

                                            View

                                        </a>

                                        <a href="{{ route('subjects.edit', $subject) }}"
                                           class="btn btn-warning btn-xs">

                                            Edit

                                        </a>

                                        <form action="{{ route('subjects.destroy', $subject) }}"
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

                                        No subjects found.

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
