<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Result;
use App\Models\Student;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $results = Result::with(['student', 'exam'])->latest()->get();

        return view('results.index', compact('results'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('results.create', $this->formData());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Result::create($this->validated($request));

        return redirect()->route('results.index')->with('success', 'Result recorded successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Result $result)
    {
        $result->load(['student', 'exam']);

        return view('results.show', compact('result'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Result $result)
    {
        return view('results.edit', array_merge($this->formData(), compact('result')));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Result $result)
    {
        $result->update($this->validated($request));

        return redirect()->route('results.index')->with('success', 'Result updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Result $result)
    {
        $result->delete();

        return redirect()->route('results.index')->with('success', 'Result deleted successfully');
    }

    private function formData(): array
    {
        return [
            'students' => Student::orderBy('first_name')->orderBy('last_name')->get(),
            'exams' => Exam::orderBy('exam_date')->orderBy('name')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'exam_id' => ['required', 'exists:exams,id'],
            'marks_obtained' => ['required', 'numeric', 'min:0', 'max:10000'],
            'grade' => ['nullable', 'string', 'max:20'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
