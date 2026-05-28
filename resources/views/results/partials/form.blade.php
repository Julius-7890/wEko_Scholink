<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Student *</label>
            <select name="student_id" class="form-control">
                <option value="">Select Student</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" @selected(old('student_id', optional($result)->student_id) == $student->id)>{{ $student->first_name }} {{ $student->last_name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Exam *</label>
            <select name="exam_id" class="form-control">
                <option value="">Select Exam</option>
                @foreach($exams as $exam)
                    <option value="{{ $exam->id }}" @selected(old('exam_id', optional($result)->exam_id) == $exam->id)>{{ $exam->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6"><div class="form-group"><label>Marks Obtained *</label><input type="number" step="0.01" name="marks_obtained" class="form-control" value="{{ old('marks_obtained', optional($result)->marks_obtained) }}"></div></div>
    <div class="col-md-6"><div class="form-group"><label>Grade</label><input type="text" name="grade" class="form-control" value="{{ old('grade', optional($result)->grade) }}"></div></div>
</div>
<div class="form-group"><label>Remarks</label><textarea name="remarks" class="form-control">{{ old('remarks', optional($result)->remarks) }}</textarea></div>
