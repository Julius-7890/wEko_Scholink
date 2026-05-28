@extends('layouts.app')

@section('content')
<div class="page-content-wrap"><div class="panel panel-default">
    <div class="panel-heading"><h3 class="panel-title">Results</h3><div class="pull-right"><a href="{{ route('results.create') }}" class="btn btn-success">Add Result</a></div></div>
    <div class="panel-body">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        <table class="table table-bordered table-striped">
            <thead><tr><th>Student</th><th>Exam</th><th>Marks</th><th>Grade</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($results as $result)
                    <tr>
                        <td>{{ optional($result->student)->first_name }} {{ optional($result->student)->last_name }}</td>
                        <td>{{ optional($result->exam)->name }}</td>
                        <td>{{ $result->marks_obtained }}</td>
                        <td>{{ $result->grade }}</td>
                        <td>
                            <a href="{{ route('results.show', $result) }}" class="btn btn-info btn-xs">View</a>
                            <a href="{{ route('results.edit', $result) }}" class="btn btn-warning btn-xs">Edit</a>
                            <form action="{{ route('results.destroy', $result) }}" method="POST" style="display:inline-block;">@csrf @method('DELETE')<button class="btn btn-danger btn-xs">Delete</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No results found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div></div>
@endsection
