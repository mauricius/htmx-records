<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Event;

test('the registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
    $response->assertSee('Register');
    $response->assertSee('Name');
    $response->assertSee('Email');
    $response->assertSee('Password');
    $response->assertSee('Confirm Password');
});

test('a user cannot register if it does not provide the name', function () {
    $response = $this->post(route('register'), [
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertOk();
    $response->assertSee('The name field is required.');

    $this->assertGuest();
});

test('a user cannot register if it does not provide the email', function () {
    $response = $this->post(route('register'), [
        'name' => 'Test User',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertOk();
    $response->assertSee('The email field is required.');

    $this->assertGuest();
});

test('a user cannot register if it does not provide the password', function () {
    $response = $this->post(route('register'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);

    $response->assertOk();
    $response->assertSee('The password field is required.');

    $this->assertGuest();
});

test('a new user can register', function () {
    Event::fake();

    $response = $this->post(route('register'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertOk();
    $response->assertHeader('HX-Redirect', route('home'));

    $this->assertAuthenticated();

    Event::assertDispatched(Illuminate\Auth\Events\Registered::class);

    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
    ]);
});
