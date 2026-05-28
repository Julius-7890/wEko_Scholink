@extends('layouts.app')

@section('content')

<div class="page-content-wrap">

    <div class="row">

        <div class="col-md-12">

            <div class="panel panel-default">

                <div class="panel-heading">
                    <h3 class="panel-title">Add Class</h3>
                </div>

                <div class="panel-body">

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('classes.store') }}" method="POST">
                        @csrf

                        @include('classes.partials.form', ['class' => null])

                        <button type="submit" class="btn btn-success">Save Class</button>
                        <a href="{{ route('classes.index') }}" class="btn btn-default">Cancel</a>
                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
