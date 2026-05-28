<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('registration screen can be rendered while a super admin is authenticated', function () {
    $superAdmin = \App\Models\User::factory()->superAdmin()->create();

    $this->actingAs($superAdmin)
        ->get('/register')
        ->assertOk()
        ->assertSee('Register');
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});
