<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\Request;
use App\Support\Tenant;

class SchoolClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::when(Tenant::schoolId(request()->user()), fn($query, $schoolId) => $query->where('school_id', $schoolId))
            ->latest()
            ->get();

        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        return view('classes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'section' => 'required|string|max:50',
            'class_teacher' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1|max:1000',
            'description' => 'nullable|string|max:1000',
        ]);

        $validated['school_id'] = Tenant::schoolId($request->user()) ?? $request->user()?->school_id;

        SchoolClass::create($validated);

        return redirect()
            ->route('classes.index')
            ->with('success', 'Class created successfully');
    }

    public function show(SchoolClass $class)
    {
        Tenant::abortIfNotSchool(request()->user(), $class->school_id);

        return view('classes.show', compact('class'));
    }

    public function edit(SchoolClass $class)
    {
        Tenant::abortIfNotSchool(request()->user(), $class->school_id);

        return view('classes.edit', compact('class'));
    }

    public function update(Request $request, SchoolClass $class)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'section' => 'required|string|max:50',
            'class_teacher' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1|max:1000',
            'description' => 'nullable|string|max:1000',
        ]);

        Tenant::abortIfNotSchool($request->user(), $class->school_id);

        $class->update($validated);

        return redirect()
            ->route('classes.show', $class)
            ->with('success', 'Class updated successfully');
    }

    public function destroy(SchoolClass $class)
    {
        Tenant::abortIfNotSchool(request()->user(), $class->school_id);

        $class->delete();

        return redirect()
            ->route('classes.index')
            ->with('success', 'Class deleted successfully');
    }
}
