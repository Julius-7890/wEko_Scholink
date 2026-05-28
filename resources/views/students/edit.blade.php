@extends('layouts.app')

@section('content')

<div class="page-content-wrap">

    <div class="row">

        <div class="col-md-12">

            <div class="panel panel-default">

                <div class="panel-heading">

                    <h3 class="panel-title">

                        Edit Student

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

                    <form action="{{ route('students.update', $student) }}"
                          method="POST" enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Student ID *</label>

                                    <input type="text"
                                           name="student_id"
                                           class="form-control @error('student_id') is-invalid @enderror"
                                           value="{{ old('student_id', $student->student_id) }}">
                                    @error('student_id')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>First Name *</label>

                                    <input type="text"
                                           name="first_name"
                                           class="form-control @error('first_name') is-invalid @enderror"
                                           value="{{ old('first_name', $student->first_name) }}">
                                    @error('first_name')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Last Name *</label>

                                    <input type="text"
                                           name="last_name"
                                           class="form-control @error('last_name') is-invalid @enderror"
                                           value="{{ old('last_name', $student->last_name) }}">
                                    @error('last_name')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Gender *</label>

                                    <select name="gender"
                                            class="form-control @error('gender') is-invalid @enderror">
                                        <option value="">Select Gender</option>
                                        <option value="Male"
                                            @selected(old('gender', $student->gender) == 'Male')>
                                            Male
                                        </option>

                                        <option value="Female"
                                            @selected(old('gender', $student->gender) == 'Female')>
                                            Female
                                        </option>

                                        <option value="Other"
                                            @selected(old('gender', $student->gender) == 'Other')>
                                            Other
                                        </option>

                                    </select>
                                    @error('gender')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Date of Birth *</label>

                                    <input type="date"
                                           name="date_of_birth"
                                           class="form-control @error('date_of_birth') is-invalid @enderror"
                                           value="{{ old('date_of_birth', $student->date_of_birth) }}">
                                    @error('date_of_birth')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Email</label>

                                    <input type="email"
                                           name="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email', $student->email) }}">
                                    @error('email')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Phone</label>

                                    <input type="text"
                                           name="phone"
                                           class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $student->phone) }}">
                                    @error('phone')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Address</label>

                                    <input type="text"
                                           name="address"
                                           class="form-control @error('address') is-invalid @enderror"
                                           value="{{ old('address', $student->address) }}">
                                    @error('address')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Class</label>

                                    <select name="class_id"
                                            class="form-control @error('class_id') is-invalid @enderror">
                                        <option value="">Select Class</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}" @selected(old('class_id', $student->class_id) == $class->id)>
                                                {{ $class->name }}{{ $class->section ? ' - '.$class->section : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('class_id')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Guardian Name</label>

                                    <input type="text"
                                           name="guardian_name"
                                           class="form-control @error('guardian_name') is-invalid @enderror"
                                           value="{{ old('guardian_name', $student->guardian_name) }}">
                                    @error('guardian_name')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Guardian Phone</label>

                                    <input type="text"
                                           name="guardian_phone"
                                           class="form-control @error('guardian_phone') is-invalid @enderror"
                                           value="{{ old('guardian_phone', $student->guardian_phone) }}">
                                    @error('guardian_phone')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Photo</label>

                                    <input type="file"
                                           name="photo"
                                           class="form-control @error('photo') is-invalid @enderror"
                                           accept="image/*">
                                    @error('photo')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                        </div>

                        <button type="submit"
                                class="btn btn-success">

                            Update Student

                        </button>

                        <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
