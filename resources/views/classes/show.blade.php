@extends('layouts.app')

@section('content')

<!-- START BREADCRUMB -->
<ul class="breadcrumb">
    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li><a href="{{ route('classes.index') }}">Classes</a></li>
    <li class="active">Class Details</li>
</ul>
<!-- END BREADCRUMB -->

<div class="page-content-wrap">

    <div class="row">

        <div class="col-md-12">

            <div class="panel panel-default">

                <div class="panel-heading">
                    <h3 class="panel-title">Class Details</h3>
                </div>

                <div class="panel-body">

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table table-bordered">
                        <tr>
                            <th>Name</th>
                            <td>{{ $class->name }}</td>
                        </tr>
                        <tr>
                            <th>Section</th>
                            <td>{{ $class->section }}</td>
                        </tr>
                        <tr>
                            <th>Class Teacher</th>
                            <td>{{ $class->class_teacher }}</td>
                        </tr>
                        <tr>
                            <th>Capacity</th>
                            <td>{{ $class->capacity }}</td>
                        </tr>
                        <tr>
                            <th>Description</th>
                            <td>{{ $class->description }}</td>
                        </tr>
                    </table>

                    <a href="{{ route('classes.edit', $class) }}" class="btn btn-warning">Edit Class</a>
                    <a href="{{ route('classes.index') }}" class="btn btn-default">Back</a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
