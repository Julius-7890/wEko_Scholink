<?php

use App\Models\User;
use App\Models\School;
use App\Models\SchoolClass;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

it('allows only super admins to view the super admin dashboard', function () {
    $admin = User::factory()->create();
    $superAdmin = User::factory()->superAdmin()->create();

    $this->actingAs($admin)
        ->get(route('super-admin.dashboard'))
        ->assertForbidden();

    $this->actingAs($superAdmin)
        ->get(route('super-admin.dashboard'))
        ->assertOk()
        ->assertSee('Super Admin Dashboard')
        ->assertSee('User Governance');
});

it('sends super admins to the super admin dashboard after login', function () {
    $superAdmin = User::factory()->superAdmin()->create([
        'email' => 'super@example.com',
        'password' => bcrypt('password'),
    ]);

    $this->post(route('login'), [
        'email' => $superAdmin->email,
        'password' => 'password',
    ])->assertRedirect(route('super-admin.dashboard', absolute: false));
});

it('lets a super admin update user roles', function () {
    $superAdmin = User::factory()->superAdmin()->create();
    $user = User::factory()->create();

    $this->actingAs($superAdmin)
        ->patch(route('super-admin.users.role.update', $user), [
            'role' => User::ROLE_TEACHER,
        ])
        ->assertRedirect(route('super-admin.dashboard'));

    expect($user->fresh()->role)->toBe(User::ROLE_TEACHER);
});

it('lets a super admin add a school with package and selected default classes', function () {
    Storage::fake('public');
    $superAdmin = User::factory()->superAdmin()->create();

    $this->actingAs($superAdmin)
        ->post(route('super-admin.schools.store'), [
            'name' => 'Academy of Hope',
            'alias' => 'AOH',
            'package' => School::PACKAGE_STANDARD,
            'email' => 'info@aoh.test',
            'admin_email' => 'admin@aoh.test',
            'principal_name' => 'Grace Admin',
            'logo' => UploadedFile::fake()->create('aoh-logo.png', 128, 'image/png'),
            'classes' => ['KG1', 'GR-10-A', 'GR-10-B'],
        ])
        ->assertRedirect(route('super-admin.dashboard'));

    $school = School::where('alias', 'AOH')->firstOrFail();
    $admin = User::where('school_id', $school->id)->where('role', User::ROLE_ADMIN)->firstOrFail();

    expect($school->package)->toBe(School::PACKAGE_STANDARD)
        ->and($school->logo)->not->toBeNull()
        ->and($admin->email)->toBe('admin@aoh.test')
        ->and($admin->login_id)->toBe('AOH-ADM-00-001')
        ->and(Hash::check(User::DEFAULT_PORTAL_PASSWORD, $admin->password))->toBeTrue()
        ->and(SchoolClass::where('school_id', $school->id)->count())->toBe(3);

    Storage::disk('public')->assertExists($school->logo);

    $this->post(route('school-admin.login.store'), [
        'email' => $admin->login_id,
        'password' => User::DEFAULT_PORTAL_PASSWORD,
    ])->assertRedirect(route('dashboard', absolute: false));

    $this->actingAs($superAdmin)
        ->get(route('super-admin.dashboard'))
        ->assertOk()
        ->assertSee('List of Schools')
        ->assertSee('System Metrics Per Package')
        ->assertSee('Academy of Hope');
});

it('redirects super admins away from the standard dashboard', function () {
    $superAdmin = User::factory()->superAdmin()->create();

    $this->actingAs($superAdmin)
        ->get(route('dashboard'))
        ->assertRedirect(route('super-admin.dashboard'));
});
