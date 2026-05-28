@extends('layouts.app')

@section('content')

<!-- START BREADCRUMB -->
<ul class="breadcrumb">
    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="active">Classes</li>
</ul>
<!-- END BREADCRUMB -->

<div class="page-content-wrap">

    <div class="row">

        <div class="col-md-12">

            <div class="panel panel-default">

                <div class="panel-heading">

                    <h3 class="panel-title">Class Management</h3>

                    <div class="pull-right">
                        <a href="{{ route('classes.create') }}" class="btn btn-success">Add Class</a>
                    </div>

                </div>

                <div class="panel-body">

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Section</th>
                                <th>Class Teacher</th>
                                <th>Capacity</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($classes as $class)
                                <tr>
                                    <td>{{ $class->id }}</td>
                                    <td>{{ $class->name }}</td>
                                    <td>{{ $class->section }}</td>
                                    <td>{{ $class->class_teacher }}</td>
                                    <td>{{ $class->capacity }}</td>
                                    <td>
                                        <a href="{{ route('classes.show', $class) }}" class="btn btn-info btn-xs">View</a>
                                        <a href="{{ route('classes.edit', $class) }}" class="btn btn-warning btn-xs">Edit</a>
                                        <form action="{{ route('classes.destroy', $class) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">No classes found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
