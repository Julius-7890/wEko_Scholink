<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SchoolAdminController extends Controller
{
    public function dashboard()
    {
        $school = auth()->user()->school;

        if (!$school) {
            abort(403, 'No school assigned');
        }

        $userCount = User::forSchool($school->id)->count();
        $studentCount = \App\Models\Student::where('school_id', $school->id)->count();
        $teacherCount = \App\Models\Teacher::where('school_id', $school->id)->count();
        $totalClasses = \App\Models\SchoolClass::where('school_id', $school->id)->count();

        $recentUsers = User::forSchool($school->id)->latest()->take(5)->get();

        return view('school-admin.dashboard', [
            'school' => $school,
            'userCount' => $userCount,
            'studentCount' => $studentCount,
            'teacherCount' => $teacherCount,
            'totalClasses' => $totalClasses,
            'recentUsers' => $recentUsers,
        ]);
    }

    public function listUsers()
    {
        $school = auth()->user()->school;

        if (!$school) {
            abort(403, 'No school assigned');
        }

        $users = User::forSchool($school->id)->paginate(15);

        return view('school-admin.users.index', [
            'school' => $school,
            'users' => $users,
        ]);
    }

    public function listStaff()
    {
        $this->ensureCanManageStaff();
        $school = auth()->user()->school;

        if (!$school) {
            abort(403, 'No school assigned');
        }

        $staff = Staff::with('user')
            ->where('school_id', $school->id)
            ->orderBy('name')
            ->paginate(15);

        return view('school-admin.staff.index', compact('school', 'staff'));
    }

    public function createStaff()
    {
        $this->ensureCanManageStaff();
        $school = auth()->user()->school;

        if (!$school) {
            abort(403, 'No school assigned');
        }

        return view('school-admin.staff.create', [
            'school' => $school,
            'roles' => $this->staffRoles(),
        ]);
    }

    public function storeStaff(Request $request)
    {
        $this->ensureCanManageStaff();
        $school = auth()->user()->school;

        if (!$school) {
            abort(403, 'No school assigned');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'role' => ['required', Rule::in(array_keys($this->staffRoles()))],
            'role_title' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'hired_at' => ['nullable', 'date'],
        ]);

        try {
            DB::beginTransaction();

            $loginId = $this->nextStaffLoginId($school, $validated['role']);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'login_id' => $loginId,
                'password' => Hash::make(User::DEFAULT_PORTAL_PASSWORD),
                'role' => $validated['role'],
                'school_id' => $school->id,
                'super_admin_id' => null,
                'is_active' => true,
            ]);

            Staff::create([
                'school_id' => $school->id,
                'user_id' => $user->id,
                'staff_id' => $loginId,
                'name' => $validated['name'],
                'role_title' => $validated['role_title'] ?: $this->staffRoles()[$validated['role']],
                'department' => $validated['department'] ?? null,
                'salary' => $validated['salary'] ?? null,
                'payroll_status' => 'active',
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'hired_at' => $validated['hired_at'] ?? null,
            ]);

            DB::commit();

            return redirect()
                ->route('school-admin.staff.index')
                ->with('success', "Staff account created. Login ID: {$loginId}. Default password: " . User::DEFAULT_PORTAL_PASSWORD);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create staff account: ' . $e->getMessage())->withInput();
        }
    }

    public function createUser()
    {
        $school = auth()->user()->school;

        if (!$school) {
            abort(403, 'No school assigned');
        }

        return view('school-admin.users.create', [
            'school' => $school,
            'roles' => array_filter(
                User::ROLES,
                fn($role) => $role !== User::ROLE_SUPER_ADMIN
            ),
        ]);
    }

    public function storeUser(Request $request)
    {
        $school = auth()->user()->school;

        if (!$school) {
            abort(403, 'No school assigned');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|max:255',
            'login_id' => 'required|string|unique:users,login_id|max:100',
            'role' => 'required|in:' . implode(',', array_keys(User::ROLES)),
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            DB::beginTransaction();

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

            DB::commit();

            return redirect()->route('school-admin.users.show', $user)
                ->with('success', "User '{$user->name}' created successfully");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create user: ' . $e->getMessage())->withInput();
        }
    }

    public function showUser(User $user)
    {
        $school = auth()->user()->school;

        // Ensure user belongs to same school
        if ($user->school_id !== $school->id) {
            abort(403, 'Unauthorized');
        }

        return view('school-admin.users.show', compact('user', 'school'));
    }

    public function editUser(User $user)
    {
        $school = auth()->user()->school;

        if ($user->school_id !== $school->id) {
            abort(403, 'Unauthorized');
        }

        return view('school-admin.users.edit', [
            'user' => $user,
            'school' => $school,
            'roles' => array_filter(
                User::ROLES,
                fn($role) => $role !== User::ROLE_SUPER_ADMIN
            ),
        ]);
    }

    public function updateUser(Request $request, User $user)
    {
        $school = auth()->user()->school;

        if ($user->school_id !== $school->id) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id . '|max:255',
            'role' => 'required|in:' . implode(',', array_keys(User::ROLES)),
        ]);

        $user->update($validated);

        return redirect()->route('school-admin.users.show', $user)
            ->with('success', 'User updated successfully');
    }

    public function deactivateUser(User $user)
    {
        $school = auth()->user()->school;

        if ($user->school_id !== $school->id) {
            abort(403, 'Unauthorized');
        }

        $user->update(['is_active' => false]);

        return back()->with('success', 'User deactivated');
    }

    public function reactivateUser(User $user)
    {
        $school = auth()->user()->school;

        if ($user->school_id !== $school->id) {
            abort(403, 'Unauthorized');
        }

        $user->update(['is_active' => true]);

        return back()->with('success', 'User reactivated');
    }

    public function resetPassword(User $user)
    {
        $school = auth()->user()->school;

        if ($user->school_id !== $school->id) {
            abort(403, 'Unauthorized');
        }

        return view('school-admin.users.reset-password', compact('user', 'school'));
    }

    public function storePassword(Request $request, User $user)
    {
        $school = auth()->user()->school;

        if ($user->school_id !== $school->id) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update([
            'password' => bcrypt($validated['password']),
            'password_changed_at' => now(),
        ]);

        return redirect()->route('school-admin.users.show', $user)
            ->with('success', 'Password reset successfully');
    }

    private function staffRoles(): array
    {
        return [
            User::ROLE_ADMIN => User::ROLES[User::ROLE_ADMIN],
            User::ROLE_PRINCIPAL => User::ROLES[User::ROLE_PRINCIPAL],
            User::ROLE_REGISTRAR => User::ROLES[User::ROLE_REGISTRAR],
            User::ROLE_TEACHER => User::ROLES[User::ROLE_TEACHER],
            User::ROLE_STAFF => User::ROLES[User::ROLE_STAFF],
        ];
    }

    private function ensureCanManageStaff(): void
    {
        abort_unless(
            in_array(auth()->user()?->role, [User::ROLE_ADMIN, User::ROLE_PRINCIPAL], true),
            403
        );
    }

    private function nextStaffLoginId(School $school, string $role): string
    {
        $roleCode = match ($role) {
            User::ROLE_ADMIN => 'ADM',
            User::ROLE_PRINCIPAL => 'PRI',
            User::ROLE_REGISTRAR => 'REG',
            User::ROLE_TEACHER => 'TCH',
            default => 'STF',
        };

        $prefix = strtoupper($school->alias ?: $school->school_code ?: 'SCH');
        $nextNumber = Staff::withoutGlobalScopes()
            ->where('school_id', $school->id)
            ->where('staff_id', 'like', $prefix . '-' . $roleCode . '-00-%')
            ->count() + 1;

        do {
            $loginId = $prefix . '-' . $roleCode . '-00-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (
            User::where('login_id', $loginId)->exists() ||
            Staff::withoutGlobalScopes()->where('staff_id', $loginId)->exists()
        );

        return $loginId;
    }
}
