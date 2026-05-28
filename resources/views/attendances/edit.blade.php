@extends('layouts.app')

@section('content')
<div class="page-content-wrap">
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
        <div class="panel-heading"><h3 class="panel-title">Edit Attendance</h3></div>
        <div class="panel-body">
            @if ($errors->any())<div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <form action="{{ route('attendances.update', $attendance) }}" method="POST">
                @csrf @method('PUT')
                @include('attendances.partials.form')
                <button class="btn btn-success" type="submit">Update Attendance</button>
                <a href="{{ route('attendances.index') }}" class="btn btn-default">Cancel</a>
            </form>
        </div>
    </div></div></div>
</div>
@endsection
