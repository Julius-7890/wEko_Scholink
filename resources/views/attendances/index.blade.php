@extends('layouts.app')

@section('content')
<div class="page-content-wrap">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Attendance</h3>
                    <div class="pull-right"><a href="{{ route('attendances.create') }}" class="btn btn-success">Record Attendance</a></div>
                </div>
                <div class="panel-body">
                    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                    <table class="table table-bordered table-striped">
                        <thead><tr><th>Date</th><th>Student</th><th>Class</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody>
                            @forelse($attendances as $attendance)
                                <tr>
                                    <td>{{ $attendance->attendance_date }}</td>
                                    <td>{{ optional($attendance->student)->first_name }} {{ optional($attendance->student)->last_name }}</td>
                                    <td>{{ optional($attendance->schoolClass)->name }}</td>
                                    <td>{{ $attendance->status }}</td>
                                    <td>
                                        <a href="{{ route('attendances.show', $attendance) }}" class="btn btn-info btn-xs">View</a>
                                        <a href="{{ route('attendances.edit', $attendance) }}" class="btn btn-warning btn-xs">Edit</a>
                                        <form action="{{ route('attendances.destroy', $attendance) }}" method="POST" style="display:inline-block;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5">No attendance records found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
