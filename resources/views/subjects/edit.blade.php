@extends('layouts.app')

@section('content')

<div class="page-content-wrap">

    <div class="row">

        <div class="col-md-12">

            <div class="panel panel-default">

                <div class="panel-heading">

                    <h3 class="panel-title">

                        Edit Subject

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

                    <form action="{{ route('subjects.update', $subject) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Subject Name *</label>

                                    <input type="text"
                                           name="name"
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $subject->name) }}">
                                    @error('name')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Subject Code *</label>

                                    <input type="text"
                                           name="code"
                                           class="form-control @error('code') is-invalid @enderror"
                                           value="{{ old('code', $subject->code) }}">
                                    @error('code')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Teacher</label>

                                    <select name="teacher_id"
                                            class="form-control @error('teacher_id') is-invalid @enderror">
                                        <option value="">Select Teacher</option>
                                        @foreach($teachers as $teacher)
                                            <option value="{{ $teacher->id }}" @selected(old('teacher_id', $subject->teacher_id) == $teacher->id)>
                                                {{ $teacher->first_name }} {{ $teacher->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('teacher_id')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Class</label>

                                    <select name="class_id"
                                            class="form-control @error('class_id') is-invalid @enderror">
                                        <option value="">Select Class</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}" @selected(old('class_id', $subject->class_id) == $class->id)>
                                                {{ $class->name }}{{ $class->section ? ' - '.$class->section : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('class_id')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Credit</label>

                                    <input type="number"
                                           name="credit"
                                           class="form-control @error('credit') is-invalid @enderror"
                                           value="{{ old('credit', $subject->credit) }}" min="1" max="20">
                                    @error('credit')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Description</label>

                                    <textarea name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', $subject->description) }}</textarea>
                                    @error('description')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                        </div>

                        <button type="submit" class="btn btn-success">

                            Update Subject

                        </button>

                        <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Cancel</a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
