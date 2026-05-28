<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use ZipArchive;

class SuperAdminController extends Controller
{
    // Middleware is handled at route level in routes/web.php
    // No constructor middleware needed

    public function dashboard()
    {
        return app(SuperAdminDashboardController::class)();
    }

    public function listSchools()
    {
        $schools = School::paginate(15);
        return view('super-admin.schools.index', compact('schools'));
    }

    public function createSchool()
    {
        return view('super-admin.create_school', [
            'packages' => School::PACKAGES,
        ]);
    }

    public function storeSchool(Request $request)
    {
        $request->merge([
            'alias' => strtoupper($request->input('alias', $request->input('school_code', ''))),
            'school_code' => strtoupper($request->input('school_code', $request->input('alias', ''))),
            'admin_email' => $request->input('admin_email', $request->input('email')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'alias' => ['required', 'string', 'max:12', 'alpha_dash', 'unique:schools,alias'],
            'school_code' => ['nullable', 'string', 'max:20', 'unique:schools,school_code'],
            'email' => ['nullable', 'email', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:500'],
            'principal_name' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'package' => ['required', Rule::in(array_keys(School::PACKAGES))],
            'subscription_started_at' => ['nullable', 'date'],
            'subscription_ends_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'classes' => ['nullable', 'array'],
            'classes.*' => ['string'],
        ]);

        try {
            DB::beginTransaction();

            $classes = $validated['classes'] ?? [];
            unset($validated['classes']);
            $validated['alias'] = strtoupper($validated['alias']);
            $validated['school_code'] = strtoupper($validated['school_code'] ?: $validated['alias']);
            $validated['status'] = School::STATUS_ACTIVE;
            $validated['subscription_started_at'] = $validated['subscription_started_at'] ?? now();

            if ($request->hasFile('logo')) {
                $validated['logo'] = $request->file('logo')->store('school-logos', 'public');
            }

            $school = School::create([
                ...$validated,
            ]);

            $this->syncDefaultClasses($school, $classes ?: collect(School::defaultClassOptions())->pluck('code')->all());
            $admin = $this->createInitialSchoolAdmin($school);

            DB::commit();

            return redirect()->route('super-admin.dashboard')
                ->with('success', "School '{$school->name}' created successfully. Admin Login ID: {$admin->login_id}. Default password: ".User::DEFAULT_PORTAL_PASSWORD);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create school: ' . $e->getMessage())->withInput();
        }
    }

    public function showSchool(School $school)
    {
        $userCount = User::forSchool($school->id)->count();
        $studentCount = \App\Models\Student::where('school_id', $school->id)->count();
        $teacherCount = \App\Models\Teacher::where('school_id', $school->id)->count();

        $users = User::forSchool($school->id)->paginate(10);

        return view('super-admin.schools.show', [
            'school' => $school,
            'userCount' => $userCount,
            'studentCount' => $studentCount,
            'teacherCount' => $teacherCount,
            'users' => $users,
        ]);
    }

    public function editSchool(School $school)
    {
        return view('super-admin.schools.edit', [
            'school' => $school,
            'packages' => School::PACKAGES,
            'statuses' => [
                School::STATUS_ACTIVE => 'Active',
                School::STATUS_SUSPENDED => 'Suspended',
            ],
        ]);
    }

    public function updateSchool(Request $request, School $school)
    {
        $request->merge([
            'alias' => strtoupper($request->input('alias', $request->input('school_code', $school->alias))),
            'school_code' => strtoupper($request->input('school_code', $request->input('alias', $school->school_code ?: $school->alias))),
            'admin_email' => $request->input('admin_email', $request->input('email', $school->admin_email)),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'alias' => ['required', 'string', 'max:12', 'alpha_dash', Rule::unique('schools', 'alias')->ignore($school)],
            'school_code' => ['nullable', 'string', 'max:20', Rule::unique('schools', 'school_code')->ignore($school)],
            'email' => ['nullable', 'email', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($school->users()->where('role', User::ROLE_ADMIN)->oldest()->value('id'))],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:500'],
            'principal_name' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'package' => ['required', Rule::in(array_keys(School::PACKAGES))],
            'status' => ['required', Rule::in([School::STATUS_ACTIVE, School::STATUS_SUSPENDED])],
            'subscription_started_at' => ['nullable', 'date'],
            'subscription_ends_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'classes' => ['nullable', 'array'],
            'classes.*' => ['string'],
        ]);

        $classes = $validated['classes'] ?? [];
        unset($validated['classes']);
        $validated['alias'] = strtoupper($validated['alias']);
        $validated['school_code'] = strtoupper($validated['school_code'] ?: $validated['alias']);

        if ($request->hasFile('logo')) {
            if ($school->logo) {
                Storage::disk('public')->delete($school->logo);
            }

            $validated['logo'] = $request->file('logo')->store('school-logos', 'public');
        }

        $school->update($validated);
        $this->syncDefaultClasses($school, $classes);
        $this->syncInitialSchoolAdmin($school);

        return redirect()->route('super-admin.dashboard')
            ->with('success', 'School updated successfully');
    }

    public function deleteSchool(School $school)
    {
        return view('super-admin.schools.delete', compact('school'));
    }

    public function destroySchool(School $school)
    {
        try {
            DB::beginTransaction();

            $schoolName = $school->name;
            $this->archiveSchool($school);
            if ($school->logo) {
                Storage::disk('public')->delete($school->logo);
            }
            $school->students()->delete();
            $school->teachers()->delete();
            $school->parents()->delete();
            $school->staff()->delete();
            $school->users()->delete();
            $school->delete();

            DB::commit();

            return redirect()->route('super-admin.schools.index')
                ->with('success', "School '{$schoolName}' has been deleted");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete school: ' . $e->getMessage());
        }
    }

    private function syncDefaultClasses(School $school, array $selectedCodes): void
    {
        $selected = collect($selectedCodes);

        foreach (School::defaultClassOptions() as $class) {
            $existing = SchoolClass::where('school_id', $school->id)->where('code', $class['code'])->first();

            if ($selected->contains($class['code'])) {
                SchoolClass::updateOrCreate(
                    ['school_id' => $school->id, 'code' => $class['code']],
                    [
                        'name' => $class['name'],
                        'section' => $class['section'],
                        'capacity' => 30,
                        'description' => 'Default class created with school setup.',
                    ]
                );
            } elseif ($existing && $existing->students()->doesntExist()) {
                $existing->delete();
            }
        }
    }

    private function createInitialSchoolAdmin(School $school): User
    {
        return User::create([
            'name' => $school->principal_name ?: $school->name.' Admin',
            'email' => $school->admin_email,
            'login_id' => $this->nextSchoolAdminLoginId($school),
            'password' => Hash::make(User::DEFAULT_PORTAL_PASSWORD),
            'role' => User::ROLE_ADMIN,
            'school_id' => $school->id,
            'super_admin_id' => null,
            'is_active' => true,
        ]);
    }

    private function syncInitialSchoolAdmin(School $school): void
    {
        $admin = $school->users()
            ->whereIn('role', [User::ROLE_ADMIN, User::ROLE_PRINCIPAL, User::ROLE_REGISTRAR])
            ->oldest()
            ->first();

        if (! $admin) {
            $this->createInitialSchoolAdmin($school);
            return;
        }

        $admin->update([
            'name' => $school->principal_name ?: $admin->name,
            'email' => $school->admin_email,
            'is_active' => true,
        ]);
    }

    private function nextSchoolAdminLoginId(School $school): string
    {
        $prefix = strtoupper($school->alias ?: $school->school_code);
        $nextNumber = User::where('school_id', $school->id)
            ->whereIn('role', [User::ROLE_ADMIN, User::ROLE_PRINCIPAL, User::ROLE_REGISTRAR])
            ->count() + 1;

        do {
            $loginId = $prefix.'-ADM-00-'.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (User::where('login_id', $loginId)->exists());

        return $loginId;
    }

    private function archiveSchool(School $school): void
    {
        Storage::disk('local')->makeDirectory('school-archives');

        $payload = [
            'school' => $school->load(['classes', 'students', 'teachers', 'parents', 'staff', 'users'])->toArray(),
            'archived_at' => now()->toIso8601String(),
        ];

        $safeAlias = Str::slug($school->alias ?: $school->name);
        $jsonPath = storage_path('app/school-archives/'.$safeAlias.'-'.$school->id.'.json');
        file_put_contents($jsonPath, json_encode($payload, JSON_PRETTY_PRINT));

        if (class_exists(ZipArchive::class)) {
            $zipPath = storage_path('app/school-archives/'.$safeAlias.'-'.$school->id.'.zip');
            $zip = new ZipArchive();

            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                $zip->addFile($jsonPath, basename($jsonPath));
                $zip->close();
                unlink($jsonPath);
            }
        }
    }

    public function toggleSchoolStatus(School $school)
    {
        $newStatus = $school->status === School::STATUS_ACTIVE
            ? School::STATUS_SUSPENDED
            : School::STATUS_ACTIVE;

        $school->update(['status' => $newStatus]);

        return back()->with('success', "School status changed to '{$newStatus}'");
    }

    public function manageUsers(School $school)
    {
        $users = User::forSchool($school->id)->paginate(15);
        return view('super-admin.schools.users', compact('school', 'users'));
    }

    public function createUser(School $school)
    {
        return view('super-admin.schools.create-user', [
            'school' => $school,
            'roles' => array_filter(
                User::ROLES,
                fn($role) => $role !== User::ROLE_SUPER_ADMIN
            ),
        ]);
    }

    public function storeUser(Request $request, School $school)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|max:255',
            'login_id' => 'required|string|unique:users,login_id|max:100',
            'role' => 'required|in:' . implode(',', array_keys(User::ROLES)),
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'login_id' => $validated['login_id'],
            'password' => bcrypt($validated['password']),
            'role' => $validated['role'],
            'school_id' => $school->id,
            'super_admin_id' => null,
            'is_active' => true,
        ]);

        return redirect()->route('super-admin.schools.show', $school)
            ->with('success', "User '{$user->name}' created successfully");
    }

    public function deactivateUser(User $user)
    {
        $user->update(['is_active' => false]);
        return back()->with('success', 'User deactivated');
    }

    public function reactivateUser(User $user)
    {
        $user->update(['is_active' => true]);
        return back()->with('success', 'User reactivated');
    }
}
