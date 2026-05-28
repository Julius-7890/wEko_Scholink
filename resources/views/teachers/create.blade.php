@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Add Teacher</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teachers.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label>Teacher ID *</label>
            <input type="text" name="teacher_id" class="form-control @error('teacher_id') is-invalid @enderror" value="{{ old('teacher_id') }}">
            @error('teacher_id')<span class="text-danger">{{ $message }}</span>@enderror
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
                <option value="Male" @selected(old('gender') == 'Male')>Male</option>
                <option value="Female" @selected(old('gender') == 'Female')>Female</option>
                <option value="Other" @selected(old('gender') == 'Other')>Other</option>
            </select>
            @error('gender')<span class="text-danger">{{ $message }}</span>@enderror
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
            <label>Qualification *</label>
            <input type="text" name="qualification" class="form-control @error('qualification') is-invalid @enderror" value="{{ old('qualification') }}">
            @error('qualification')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Subject Specialty *</label>
            <input type="text" name="subject_specialty" class="form-control @error('subject_specialty') is-invalid @enderror" value="{{ old('subject_specialty') }}">
            @error('subject_specialty')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Salary *</label>
            <input type="number" step="0.01" name="salary" class="form-control @error('salary') is-invalid @enderror" value="{{ old('salary') }}">
            @error('salary')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Photo</label>
            <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
            @error('photo')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <br>

        <button type="submit" class="btn btn-success">
            Save Teacher
        </button>

        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

</div>

@endsection
