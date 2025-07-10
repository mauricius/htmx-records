<?php

declare(strict_types=1);

use App\Models\User;

test('login screen can be rendered', function () {
    $response = $this->get(route('login'));

    $response->assertOk();
});

test('login screen can be rendered in a modal via HTMX', function () {
    $response = $this->get(route('login'), [
        'HX-Request' => 'true',
    ]);

    $response->assertOk();
    $response->assertSee('Login');
    $response->assertDontSee('<html');
});

test('users can not authenticate with invalid email', function () {
    $user = User::factory()->create([
        'email' => 'correct@htmx-records.com',
        'password' => bcrypt('correct-password'),
    ]);

    $response = $this->post(route('login'), [
        'email' => 'invalid@htmx-records.com',
        'password' => 'correct-password',
    ]);

    $response->assertOk();
    $response->assertSee('These credentials do not match our records.');

    $this->assertGuest();
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertOk();
    $response->assertSee('These credentials do not match our records.');

    $this->assertGuest();
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertOk();
    $response->assertHeader('hx-refresh', true);

    $this->assertAuthenticated();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->post(route('logout'));

    $response->assertRedirect('/');

    $this->assertGuest();
});
