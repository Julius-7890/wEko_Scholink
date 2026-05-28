<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $attendances = Attendance::with(['student', 'schoolClass'])->latest('attendance_date')->get();

        return view('attendances.index', compact('attendances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('attendances.create', $this->formData());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['school_id'] = auth()->user()->school_id;
        Attendance::create($data);

        return redirect()->route('attendances.index')->with('success', 'Attendance recorded successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Attendance $attendance)
    {
        $attendance->load(['student', 'schoolClass']);

        return view('attendances.show', compact('attendance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Attendance $attendance)
    {
        return view('attendances.edit', array_merge($this->formData(), compact('attendance')));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Attendance $attendance)
    {
        $attendance->update($this->validated($request));

        return redirect()->route('attendances.index')->with('success', 'Attendance updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()->route('attendances.index')->with('success', 'Attendance deleted successfully');
    }

    private function formData(): array
    {
        $schoolId = auth()->user()->school_id;
        return [
            'students' => Student::where('school_id', $schoolId)->orderBy('first_name')->orderBy('last_name')->get(),
            'classes' => SchoolClass::where('school_id', $schoolId)->orderBy('name')->orderBy('section')->get(),
            'statuses' => ['Present', 'Absent', 'Late', 'Excused'],
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'school_class_id' => ['nullable', 'exists:school_classes,id'],
            'attendance_date' => ['required', 'date'],
            'status' => ['required', Rule::in(['Present', 'Absent', 'Late', 'Excused'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
