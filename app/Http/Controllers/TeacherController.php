<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Support\Tenant;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::when(Tenant::schoolId(request()->user()), fn($query, $schoolId) => $query->where('school_id', $schoolId))
            ->latest()
            ->get();

        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'string', 'max:255', Rule::unique('teachers', 'teacher_id')],
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female,Other',
            'email' => ['nullable', 'email', 'max:255', Rule::unique('teachers', 'email')],
            'phone' => 'nullable|string|max:20',
            'qualification' => 'required|string|max:255',
            'subject_specialty' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0|max:999999.99',
            'address' => 'nullable|string|max:500',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('teachers', 'public');
        }

        $validated['school_id'] = Tenant::schoolId($request->user()) ?? $request->user()?->school_id;

        Teacher::create($validated);

        return redirect()
            ->route('teachers.index')
            ->with('success', 'Teacher added successfully');
    }

    public function show(Teacher $teacher)
    {
        Tenant::abortIfNotSchool(request()->user(), $teacher->school_id);

        return view('teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        Tenant::abortIfNotSchool(request()->user(), $teacher->school_id);

        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'string', 'max:255', Rule::unique('teachers', 'teacher_id')->ignore($teacher)],
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female,Other',
            'email' => ['nullable', 'email', 'max:255', Rule::unique('teachers', 'email')->ignore($teacher)],
            'phone' => 'nullable|string|max:20',
            'qualification' => 'required|string|max:255',
            'subject_specialty' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0|max:999999.99',
            'address' => 'nullable|string|max:500',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        Tenant::abortIfNotSchool($request->user(), $teacher->school_id);

        if ($request->hasFile('photo')) {
            if ($teacher->photo) {
                Storage::disk('public')->delete($teacher->photo);
            }

            $validated['photo'] = $request->file('photo')->store('teachers', 'public');
        }

        $teacher->update($validated);

        return redirect()
            ->route('teachers.show', $teacher)
            ->with('success', 'Teacher updated successfully');
    }

    public function destroy(Teacher $teacher)
    {
        Tenant::abortIfNotSchool(request()->user(), $teacher->school_id);

        if ($teacher->photo) {
            Storage::disk('public')->delete($teacher->photo);
        }

        $teacher->delete();

        return redirect()
            ->route('teachers.index')
            ->with('success', 'Teacher deleted successfully');
    }
}
