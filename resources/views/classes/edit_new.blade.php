@extends('layouts.app')

@section('content')

<div class="page-content-wrap">

    <div class="row">

        <div class="col-md-12">

            <div class="panel panel-default">

                <div class="panel-heading">

                    <h3 class="panel-title">

                        Edit Class

                    </h3>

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

                    <form action="{{ route('classes.update', $class) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Name *</label>

                                    <input type="text"
                                           name="name"
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $class->name) }}">
                                    @error('name')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Section *</label>

                                    <input type="text"
                                           name="section"
                                           class="form-control @error('section') is-invalid @enderror"
                                           value="{{ old('section', $class->section) }}">
                                    @error('section')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Class Teacher *</label>

                                    <input type="text"
                                           name="class_teacher"
                                           class="form-control @error('class_teacher') is-invalid @enderror"
                                           value="{{ old('class_teacher', $class->class_teacher) }}">
                                    @error('class_teacher')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Capacity *</label>

                                    <input type="number"
                                           name="capacity"
                                           class="form-control @error('capacity') is-invalid @enderror"
                                           value="{{ old('capacity', $class->capacity) }}"
                                           min="1">
                                    @error('capacity')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-12">

                                <div class="form-group">

                                    <label>Description</label>

                                    <textarea name="description"
                                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $class->description) }}</textarea>
                                    @error('description')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                        </div>

                        <button type="submit"
                                class="btn btn-success">

                            Update Class

                        </button>

                        <a href="{{ route('classes.index') }}" class="btn btn-secondary">Cancel</a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
