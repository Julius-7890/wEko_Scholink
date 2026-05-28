<div class="row">

    <div class="col-md-6">
        <div class="form-group">
            <label>Name *</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', optional($class)->name) }}">
            @error('name')<span class="text-danger">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Section *</label>
            <input type="text" name="section" class="form-control @error('section') is-invalid @enderror" value="{{ old('section', optional($class)->section) }}">
            @error('section')<span class="text-danger">{{ $message }}</span>@enderror
        </div>
    </div>

</div>

<div class="row">

    <div class="col-md-6">
        <div class="form-group">
            <label>Class Teacher *</label>
            <input type="text" name="class_teacher" class="form-control @error('class_teacher') is-invalid @enderror" value="{{ old('class_teacher', optional($class)->class_teacher) }}">
            @error('class_teacher')<span class="text-danger">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Capacity *</label>
            <input type="number" name="capacity" class="form-control @error('capacity') is-invalid @enderror" value="{{ old('capacity', optional($class)->capacity) }}">
            @error('capacity')<span class="text-danger">{{ $message }}</span>@enderror
        </div>
    </div>

</div>

<div class="form-group">
    <label>Description</label>
    <textarea name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', optional($class)->description) }}</textarea>
    @error('description')<span class="text-danger">{{ $message }}</span>@enderror
</div>
