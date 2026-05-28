@extends('layouts.app')

@section('content')

<!-- START BREADCRUMB -->
<ul class="breadcrumb">
    <li><a href="#">Dashboard</a></li>
    <li><a href="{{ route('subjects.index') }}">Subjects</a></li>
    <li class="active">Subject Details</li>
</ul>
<!-- END BREADCRUMB -->

<div class="page-content-wrap">

    <div class="row">

        <div class="col-md-12">

            <div class="panel panel-default">

                <div class="panel-heading">

                    <h3 class="panel-title">

                        Subject Profile

                    </h3>

                </div>

                <div class="panel-body">

                    <table class="table table-bordered">

                        <tr>
                            <th>Code</th>
                            <td>{{ $subject->code }}</td>
                        </tr>

                        <tr>
                            <th>Name</th>
                            <td>{{ $subject->name }}</td>
                        </tr>

                        <tr>
                            <th>Teacher</th>
                            <td>
                                {{ optional($subject->teacher)->first_name }}
                                {{ optional($subject->teacher)->last_name }}
                            </td>
                        </tr>

                        <tr>
                            <th>Class</th>
                            <td>{{ optional($subject->schoolClass)->name }}{{ optional($subject->schoolClass)->section ? ' - '.$subject->schoolClass->section : '' }}</td>
                        </tr>

                        <tr>
                            <th>Credit</th>
                            <td>{{ $subject->credit }}</td>
                        </tr>

                        <tr>
                            <th>Description</th>
                            <td>{{ $subject->description }}</td>
                        </tr>

                    </table>

                    <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-warning">

                        Edit Subject

                    </a>

                    <a href="{{ route('subjects.index') }}" class="btn btn-default">

                        Back

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
