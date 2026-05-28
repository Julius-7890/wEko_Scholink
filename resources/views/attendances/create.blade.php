@extends('layouts.app')

@section('content')
<div class="page-content-wrap">
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
        <div class="panel-heading"><h3 class="panel-title">Record Attendance</h3></div>
        <div class="panel-body">
            @if ($errors->any())<div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <form action="{{ route('attendances.store') }}" method="POST">
                @csrf
                @include('attendances.partials.form', ['attendance' => null])
                <button class="btn btn-success" type="submit">Save Attendance</button>
                <a href="{{ route('attendances.index') }}" class="btn btn-default">Cancel</a>
            </form>
        </div>
    </div></div></div>
</div>
@endsection
