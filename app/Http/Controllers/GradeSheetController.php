<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\View\View;

class GradeSheetController extends Controller
{
    public function show(Student $student): View
    {
        $student->load(['school', 'schoolClass', 'user', 'results.exam']);

        return view('results.grade-sheet', compact('student'));
    }
}
