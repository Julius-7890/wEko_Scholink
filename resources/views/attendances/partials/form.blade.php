<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Student *</label>
            <select name="student_id" class="form-control">
                <option value="">Select Student</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" @selected(old('student_id', optional($attendance)->student_id) == $student->id)>{{ $student->first_name }} {{ $student->last_name }}</option>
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
                    <option value="{{ $class->id }}" @selected(old('school_class_id', optional($attendance)->school_class_id) == $class->id)>{{ $class->name }}{{ $class->section ? ' - '.$class->section : '' }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Date *</label>
            <input type="date" name="attendance_date" class="form-control" value="{{ old('attendance_date', optional($attendance)->attendance_date) }}">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Status *</label>
            <select name="status" class="form-control">
                <option value="">Select Status</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected(old('status', optional($attendance)->status) == $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
<div class="form-group">
    <label>Notes</label>
    <textarea name="notes" class="form-control">{{ old('notes', optional($attendance)->notes) }}</textarea>
</div>
