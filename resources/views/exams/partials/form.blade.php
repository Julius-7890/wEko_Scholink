<div class="row">
    <div class="col-md-6"><div class="form-group"><label>Name *</label><input type="text" name="name" class="form-control" value="{{ old('name', optional($exam)->name) }}"></div></div>
    <div class="col-md-6"><div class="form-group"><label>Date *</label><input type="date" name="exam_date" class="form-control" value="{{ old('exam_date', optional($exam)->exam_date) }}"></div></div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Subject</label>
            <select name="subject_id" class="form-control">
                <option value="">Select Subject</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected(old('subject_id', optional($exam)->subject_id) == $subject->id)>{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Class</label>
            <select name="school_class_id" class="form-control">
                <option value="">Select Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" @selected(old('school_class_id', optional($exam)->school_class_id) == $class->id)>{{ $class->name }}{{ $class->section ? ' - '.$class->section : '' }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
<div class="form-group"><label>Total Marks *</label><input type="number" name="total_marks" class="form-control" value="{{ old('total_marks', optional($exam)->total_marks ?? 100) }}"></div>
<div class="form-group"><label>Description</label><textarea name="description" class="form-control">{{ old('description', optional($exam)->description) }}</textarea></div>
