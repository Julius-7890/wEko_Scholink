@extends('layouts.app')

@section('content')
<div class="page-content-wrap"><div class="panel panel-default">
    <div class="panel-heading"><h3 class="panel-title">Exam Details</h3></div>
    <div class="panel-body">
        <table class="table table-bordered">
            <tr><th>Name</th><td>{{ $exam->name }}</td></tr>
            <tr><th>Subject</th><td>{{ optional($exam->subject)->name }}</td></tr>
            <tr><th>Class</th><td>{{ optional($exam->schoolClass)->name }}</td></tr>
            <tr><th>Date</th><td>{{ $exam->exam_date }}</td></tr>
            <tr><th>Total Marks</th><td>{{ $exam->total_marks }}</td></tr>
            <tr><th>Description</th><td>{{ $exam->description }}</td></tr>
        </table>
        <a href="{{ route('exams.edit', $exam) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('exams.index') }}" class="btn btn-default">Back</a>
    </div>
</div></div>
@endsection
