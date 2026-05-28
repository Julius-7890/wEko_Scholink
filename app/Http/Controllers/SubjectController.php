<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\SchoolClass;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with(['teacher', 'schoolClass'])->latest()->get();

        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        $schoolId = auth()->user()->school_id;
        $teachers = Teacher::where('school_id', $schoolId)->orderBy('first_name')->orderBy('last_name')->get();
        $classes = SchoolClass::where('school_id', $schoolId)->orderBy('name')->orderBy('section')->get();

        return view('subjects.create', compact('teachers', 'classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', Rule::unique('subjects', 'code')],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'class_id' => ['nullable', 'exists:school_classes,id'],
            'credit' => ['required', 'integer', 'min:1', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['school_id'] = auth()->user()->school_id;
        Subject::create($validated);

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Subject created successfully');
    }

    public function show(Subject $subject)
    {
        $subject->load(['teacher', 'schoolClass']);

        return view('subjects.show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        $schoolId = auth()->user()->school_id;
        $teachers = Teacher::where('school_id', $schoolId)->orderBy('first_name')->orderBy('last_name')->get();
        $classes = SchoolClass::where('school_id', $schoolId)->orderBy('name')->orderBy('section')->get();

        return view('subjects.edit', compact('subject', 'teachers', 'classes'));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', Rule::unique('subjects', 'code')->ignore($subject)],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'class_id' => ['nullable', 'exists:school_classes,id'],
            'credit' => ['required', 'integer', 'min:1', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $subject->update($validated);

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Subject updated successfully');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Subject deleted successfully');
    }
}
