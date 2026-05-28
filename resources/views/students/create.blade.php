@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Add Student</h2>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label>Student ID *</label>
            <input type="text" name="student_id" class="form-control @error('student_id') is-invalid @enderror" value="{{ old('student_id') }}">
            @error('student_id')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>First Name *</label>
            <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}">
            @error('first_name')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Last Name *</label>
            <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}">
            @error('last_name')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Gender *</label>

            <select name="gender" class="form-control @error('gender') is-invalid @enderror">
                <option value="">Select Gender</option>
                <option value="Male" @selected(old('gender')=='Male' )>Male</option>
                <option value="Female" @selected(old('gender')=='Female' )>Female</option>
                <option value="Other" @selected(old('gender')=='Other' )>Other</option>
            </select>
            @error('gender')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Date of Birth *</label>
            <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth') }}">
            @error('date_of_birth')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
            @error('email')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
            @error('phone')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address" class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
            @error('address')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Class</label>
            <select name="class_id" class="form-control @error('class_id') is-invalid @enderror">
                <option value="">Select Class</option>
                @foreach($classes as $class)
                <option value="{{ $class->id }}" @selected(old('class_id')==$class->id)>
                    {{ $class->name }}{{ $class->section ? ' - '.$class->section : '' }}{{ $class->school ? ' | '.$class->school->alias : '' }}
                </option>
                @endforeach
            </select>
            @error('class_id')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Guardian Name</label>
            <input type="text" name="guardian_name" class="form-control @error('guardian_name') is-invalid @enderror" value="{{ old('guardian_name') }}">
            @error('guardian_name')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Guardian Relationship</label>
            <input type="text" name="guardian_relationship" class="form-control @error('guardian_relationship') is-invalid @enderror" value="{{ old('guardian_relationship') }}" placeholder="Mother, Father, Guardian">
            @error('guardian_relationship')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Guardian Email</label>
            <input type="email" name="guardian_email" class="form-control @error('guardian_email') is-invalid @enderror" value="{{ old('guardian_email') }}">
            @error('guardian_email')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Guardian Phone</label>
            <input type="text" name="guardian_phone" class="form-control @error('guardian_phone') is-invalid @enderror" value="{{ old('guardian_phone') }}">
            @error('guardian_phone')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Photo</label>
            <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
            @error('photo')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <br>

        <button type="submit" class="btn btn-success">
            Save Student
        </button>

        <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

</div>

@endsection
