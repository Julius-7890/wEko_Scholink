@extends('layouts.app')

@section('content')
<div class="page-content-wrap">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">Exams</h3>
            <div class="pull-right"><a href="{{ route('exams.create') }}" class="btn btn-success">Add Exam</a></div>
        </div>
        <div class="panel-body">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            <table class="table table-bordered table-striped">
                <thead><tr><th>Name</th><th>Subject</th><th>Class</th><th>Date</th><th>Total Marks</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($exams as $exam)
                        <tr>
                            <td>{{ $exam->name }}</td>
                            <td>{{ optional($exam->subject)->name }}</td>
                            <td>{{ optional($exam->schoolClass)->name }}</td>
                            <td>{{ $exam->exam_date }}</td>
                            <td>{{ $exam->total_marks }}</td>
                            <td>
                                <a href="{{ route('exams.show', $exam) }}" class="btn btn-info btn-xs">View</a>
                                <a href="{{ route('exams.edit', $exam) }}" class="btn btn-warning btn-xs">Edit</a>
                                <form action="{{ route('exams.destroy', $exam) }}" method="POST" style="display:inline-block;">@csrf @method('DELETE')<button class="btn btn-danger btn-xs">Delete</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">No exams found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
