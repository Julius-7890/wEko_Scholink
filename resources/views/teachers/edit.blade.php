@extends('layouts.app')

@section('content')

<div class="page-content-wrap">

    <div class="row">

        <div class="col-md-12">

            <div class="panel panel-default">

                <div class="panel-heading">

                    <h3 class="panel-title">

                        Edit Teacher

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

                    <form action="{{ route('teachers.update', $teacher) }}"
                          method="POST" enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Teacher ID *</label>

                                    <input type="text"
                                           name="teacher_id"
                                           class="form-control @error('teacher_id') is-invalid @enderror"
                                           value="{{ old('teacher_id', $teacher->teacher_id) }}">
                                    @error('teacher_id')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>First Name *</label>

                                    <input type="text"
                                           name="first_name"
                                           class="form-control @error('first_name') is-invalid @enderror"
                                           value="{{ old('first_name', $teacher->first_name) }}">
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
                                           value="{{ old('last_name', $teacher->last_name) }}">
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
                                            @selected(old('gender', $teacher->gender) == 'Male')>
                                            Male
                                        </option>

                                        <option value="Female"
                                            @selected(old('gender', $teacher->gender) == 'Female')>
                                            Female
                                        </option>

                                        <option value="Other"
                                            @selected(old('gender', $teacher->gender) == 'Other')>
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

                                    <label>Email</label>

                                    <input type="email"
                                           name="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email', $teacher->email) }}">
                                    @error('email')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Phone</label>

                                    <input type="text"
                                           name="phone"
                                           class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $teacher->phone) }}">
                                    @error('phone')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Qualification *</label>

                                    <input type="text"
                                           name="qualification"
                                           class="form-control @error('qualification') is-invalid @enderror"
                                           value="{{ old('qualification', $teacher->qualification) }}">
                                    @error('qualification')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Subject Specialty *</label>

                                    <input type="text"
                                           name="subject_specialty"
                                           class="form-control @error('subject_specialty') is-invalid @enderror"
                                           value="{{ old('subject_specialty', $teacher->subject_specialty) }}">
                                    @error('subject_specialty')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Salary *</label>

                                    <input type="number"
                                           step="0.01"
                                           name="salary"
                                           class="form-control @error('salary') is-invalid @enderror"
                                           value="{{ old('salary', $teacher->salary) }}">
                                    @error('salary')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>Address</label>

                                    <input type="text"
                                           name="address"
                                           class="form-control @error('address') is-invalid @enderror"
                                           value="{{ old('address', $teacher->address) }}">
                                    @error('address')<span class="text-danger">{{ $message }}</span>@enderror

                                </div>

                            </div>

                        </div>

                        <div class="row">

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

                            Update Teacher

                        </button>

                        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Cancel</a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
