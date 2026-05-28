@extends('layouts.app')

@section('content')
<div class="page-content-wrap">
    <div class="panel panel-default">
        <div class="panel-heading"><h3 class="panel-title">Attendance Details</h3></div>
        <div class="panel-body">
            <table class="table table-bordered">
                <tr><th>Date</th><td>{{ $attendance->attendance_date }}</td></tr>
                <tr><th>Student</th><td>{{ optional($attendance->student)->first_name }} {{ optional($attendance->student)->last_name }}</td></tr>
                <tr><th>Class</th><td>{{ optional($attendance->schoolClass)->name }}</td></tr>
                <tr><th>Status</th><td>{{ $attendance->status }}</td></tr>
                <tr><th>Notes</th><td>{{ $attendance->notes }}</td></tr>
            </table>
            <a href="{{ route('attendances.edit', $attendance) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('attendances.index') }}" class="btn btn-default">Back</a>
        </div>
    </div>
</div>
@endsection
