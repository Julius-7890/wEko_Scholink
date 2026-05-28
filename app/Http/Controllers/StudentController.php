<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\SchoolParent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Support\Tenant;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('schoolClass')
            ->when(Tenant::schoolId(request()->user()), fn($query, $schoolId) => $query->where('school_id', $schoolId))
            ->latest()
            ->get();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        $classes = SchoolClass::with('school')
            ->when(Tenant::schoolId(request()->user()), fn($query, $schoolId) => $query->where('school_id', $schoolId))
            ->orderBy('name')
            ->orderBy('section')
            ->get();

        return view('students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'string', 'max:255', Rule::unique('students', 'student_id')],
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female,Other',
            'date_of_birth' => 'required|date',
            'email' => ['nullable', 'email', 'max:255', Rule::unique('students', 'email')],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'class_id' => ['nullable', 'exists:school_classes,id'],
            'guardian_name' => 'nullable|string|max:255',
            'guardian_email' => ['nullable', 'email', 'max:255'],
            'guardian_phone' => 'nullable|string|max:20',
            'guardian_relationship' => ['nullable', 'string', 'max:80'],
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $class = ! empty($validated['class_id']) ? SchoolClass::with('school')->find($validated['class_id']) : null;
        Tenant::abortIfNotSchool($request->user(), $class?->school_id);
        $school = $class?->school ?? $request->user()?->school;
        $studentLoginId = $this->studentLoginId($school?->alias ?? 'SCH', $class, $validated['student_id']);
        $parent = null;

        DB::transaction(function () use (&$validated, &$parent, $request, $school, $studentLoginId) {
            if ($request->hasFile('photo')) {
                $validated['photo'] = $request->file('photo')->store('students', 'public');
            }

            $studentEmail = $this->availableUserEmail($validated['email'] ?? null, $studentLoginId);

            $studentUser = User::create([
                'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $studentEmail,
                'login_id' => $studentLoginId,
                'password' => Hash::make(User::DEFAULT_PORTAL_PASSWORD),
                'role' => User::ROLE_STUDENT,
                'school_id' => $school?->id,
            ]);

            if (! empty($validated['guardian_name'])) {
                $parent = $this->resolveParentPortal($school?->id, $school?->alias ?? 'SCH', $validated);
            }

            unset($validated['guardian_email'], $validated['guardian_relationship']);
            $validated['school_id'] = $school?->id;
            $validated['user_id'] = $studentUser->id;

            $student = Student::create($validated);

            if ($parent) {
                $student->parents()->syncWithoutDetaching([$parent->id]);
            }
        });

        return redirect()
            ->route('students.index')
            ->with('success', 'Student created successfully. Student login: ' . $studentLoginId . ($parent ? ' Parent login: ' . $parent->parent_id : '') . ' Default password: ' . User::DEFAULT_PORTAL_PASSWORD);
    }

    public function show(Student $student)
    {
        $student->load(['school', 'schoolClass', 'parents', 'user']);
        Tenant::abortIfNotSchool(request()->user(), $student->school_id);

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        Tenant::abortIfNotSchool(request()->user(), $student->school_id);

        $classes = SchoolClass::with('school')
            ->when(Tenant::schoolId(request()->user()), fn($query, $schoolId) => $query->where('school_id', $schoolId))
            ->orderBy('name')
            ->orderBy('section')
            ->get();

        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'string', 'max:255', Rule::unique('students', 'student_id')->ignore($student)],
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female,Other',
            'date_of_birth' => 'required|date',
            'email' => ['nullable', 'email', 'max:255', Rule::unique('students', 'email')->ignore($student)],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'class_id' => ['nullable', 'exists:school_classes,id'],
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        Tenant::abortIfNotSchool($request->user(), $student->school_id);

        if (! empty($validated['class_id'])) {
            $class = SchoolClass::find($validated['class_id']);
            Tenant::abortIfNotSchool($request->user(), $class?->school_id);
        }

        if ($request->hasFile('photo')) {
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }

            $validated['photo'] = $request->file('photo')->store('students', 'public');
        }

        $student->update($validated);

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully');
    }

    public function destroy(Student $student)
    {
        Tenant::abortIfNotSchool(request()->user(), $student->school_id);

        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }

        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully');
    }

    private function studentLoginId(string $schoolAlias, ?SchoolClass $class, string $studentId): string
    {
        $grade = $class?->code ?: Str::upper(Str::slug($class?->name ?: 'GEN', '-'));
        $grade = preg_replace('/-?[AB]$/', '', $grade) ?: 'GEN';

        return Str::upper($schoolAlias . '-' . $grade . '-' . $studentId);
    }

    private function parentLoginId(string $schoolAlias): string
    {
        $next = SchoolParent::withoutGlobalScopes()->count() + 1;

        do {
            $loginId = Str::upper($schoolAlias . '-P/G-00-' . str_pad((string) $next, 3, '0', STR_PAD_LEFT));
            $next++;
        } while (
            User::where('login_id', $loginId)->exists() ||
            SchoolParent::withoutGlobalScopes()->where('parent_id', $loginId)->exists()
        );

        return $loginId;
    }

    private function resolveParentPortal(?int $schoolId, string $schoolAlias, array $validated): SchoolParent
    {
        $guardianEmail = $validated['guardian_email'] ?? null;
        $existingUser = $guardianEmail
            ? User::where('email', $guardianEmail)->where('school_id', $schoolId)->first()
            : null;

        if ($existingUser && $existingUser->role === User::ROLE_PARENT) {
            return SchoolParent::firstOrCreate(
                ['user_id' => $existingUser->id],
                [
                    'school_id' => $schoolId,
                    'parent_id' => $existingUser->login_id ?: $this->parentLoginId($schoolAlias),
                    'name' => $validated['guardian_name'],
                    'relationship' => $validated['guardian_relationship'] ?? null,
                    'email' => $guardianEmail,
                    'phone' => $validated['guardian_phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                ]
            );
        }

        $parentLoginId = $this->parentLoginId($schoolAlias);
        $parentEmail = $this->availableUserEmail($guardianEmail, $parentLoginId);

        $parentUser = User::create([
            'name' => $validated['guardian_name'],
            'email' => $parentEmail,
            'login_id' => $parentLoginId,
            'password' => Hash::make(User::DEFAULT_PORTAL_PASSWORD),
            'role' => User::ROLE_PARENT,
            'school_id' => $schoolId,
        ]);

        return SchoolParent::create([
            'school_id' => $schoolId,
            'user_id' => $parentUser->id,
            'parent_id' => $parentLoginId,
            'name' => $validated['guardian_name'],
            'relationship' => $validated['guardian_relationship'] ?? null,
            'email' => $guardianEmail,
            'phone' => $validated['guardian_phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);
    }

    private function availableUserEmail(?string $preferredEmail, string $loginId): string
    {
        if ($preferredEmail && ! User::where('email', $preferredEmail)->exists()) {
            return $preferredEmail;
        }

        $next = 0;

        do {
            $email = strtolower($loginId) . ($next ? '-' . $next : '') . '@portal.local';
            $next++;
        } while (User::where('email', $email)->exists());

        return $email;
    }
}
