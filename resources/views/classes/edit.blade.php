@extends('layouts.app')

@section('content')

<div class="page-content-wrap">

    <div class="row">

        <div class="col-md-12">

            <div class="panel panel-default">

                <div class="panel-heading">
                    <h3 class="panel-title">Edit Class</h3>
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

                    <form action="{{ route('classes.update', $class) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @include('classes.partials.form')

                        <button type="submit" class="btn btn-success">Update Class</button>
                        <a href="{{ route('classes.index') }}" class="btn btn-default">Cancel</a>
                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
