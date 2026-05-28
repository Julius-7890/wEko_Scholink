<?php

use App\Models\User;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('school admin login screen can be rendered even when another user is authenticated', function () {
    $superAdmin = User::factory()->superAdmin()->create();

    $this->actingAs($superAdmin)
        ->get(route('school-admin.login'))
        ->assertOk()
        ->assertSee('School Admin Login');
});

test('super admin can authenticate while a school admin remains authenticated', function () {
    $schoolAdmin = User::factory()->create([
        'role' => User::ROLE_ADMIN,
        'email' => 'active-school-admin@example.com',
    ]);
    $superAdmin = User::factory()->superAdmin()->create([
        'email' => 'active-super-admin@example.com',
        'password' => bcrypt('password'),
    ]);

    $this->actingAs($schoolAdmin)
        ->get(route('super-admin.login'))
        ->assertOk();

    $this->post(route('super-admin.login.post'), [
        'login_id' => $superAdmin->email,
        'password' => 'password',
    ])->assertRedirect(route('super-admin.dashboard'));

    $this->assertAuthenticatedAs($schoolAdmin, 'web');
    $this->assertAuthenticatedAs($superAdmin, 'super_admin');
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('school admins can authenticate through the school admin login endpoint', function () {
    $admin = User::factory()->create([
        'role' => User::ROLE_ADMIN,
        'email' => 'admin-login@example.com',
        'password' => bcrypt('password'),
    ]);

    $this->post(route('school-admin.login.store'), [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticatedAs($admin);
});

test('non school admins cannot use the school admin login endpoint', function () {
    $teacher = User::factory()->create([
        'role' => User::ROLE_TEACHER,
        'email' => 'teacher-login@example.com',
        'password' => bcrypt('password'),
    ]);

    $this->from(route('school-admin.login'))
        ->post(route('school-admin.login.store'), [
            'email' => $teacher->email,
            'password' => 'password',
        ])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
