@extends('layouts.app')

@section('content')
<div class="page-content-wrap"><div class="panel panel-default">
    <div class="panel-heading"><h3 class="panel-title">Edit Exam</h3></div>
    <div class="panel-body">
        @if ($errors->any())<div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form action="{{ route('exams.update', $exam) }}" method="POST">
            @csrf @method('PUT')
            @include('exams.partials.form')
            <button class="btn btn-success" type="submit">Update Exam</button>
            <a href="{{ route('exams.index') }}" class="btn btn-default">Cancel</a>
        </form>
    </div>
</div></div>
@endsection
