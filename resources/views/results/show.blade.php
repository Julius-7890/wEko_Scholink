@extends('layouts.app')

@section('content')
<div class="page-content-wrap"><div class="panel panel-default">
    <div class="panel-heading"><h3 class="panel-title">Result Details</h3></div>
    <div class="panel-body">
        <table class="table table-bordered">
            <tr><th>Student</th><td>{{ optional($result->student)->first_name }} {{ optional($result->student)->last_name }}</td></tr>
            <tr><th>Exam</th><td>{{ optional($result->exam)->name }}</td></tr>
            <tr><th>Marks</th><td>{{ $result->marks_obtained }}</td></tr>
            <tr><th>Grade</th><td>{{ $result->grade }}</td></tr>
            <tr><th>Remarks</th><td>{{ $result->remarks }}</td></tr>
        </table>
        <a href="{{ route('results.edit', $result) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('results.index') }}" class="btn btn-default">Back</a>
    </div>
</div></div>
@endsection
