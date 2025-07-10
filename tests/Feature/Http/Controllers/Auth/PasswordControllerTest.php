<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('a user can update password with correct current password', function () {
    $user = User::factory()->create([
        'password' => Hash::make('old-password'),
    ]);

    $newPassword = 'NewPassword123!';

    $response = $this->actingAs($user)
        ->put(route('password.update'), [
            'current_password' => 'old-password',
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ]);

    $response->assertOk();

    $user->refresh();

    $this->assertTrue(Hash::check($newPassword, $user->password));
});

test('a user cannot update its password when it submits the wrong current password', function () {
    $user = User::factory()->create([
        'password' => Hash::make('old-password'),
    ]);

    $response = $this->actingAs($user)
        ->put(route('password.update'), [
            'current_password' => 'wrong-password',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ]);

    $response->assertOk();
    $response->assertSee('The password is incorrect.');

    $user->refresh();

    $this->assertFalse(Hash::check('NewPassword123!', $user->password));
});

test('validation fails if password confirmation does not match', function () {
    $user = User::factory()->create([
        'password' => Hash::make('old-password'),
    ]);

    $response = $this->actingAs($user)
        ->put(route('password.update'), [
            'current_password' => 'old-password',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'DifferentPassword!',
        ]);

    $response->assertOk();
    $response->assertSee('The password field confirmation does not match.');

    $user->refresh();

    $this->assertFalse(Hash::check('NewPassword123!', $user->password));
});

test('an unauthenticated user cannot update password', function () {
    $response = $this->put(route('password.update'), [
        'current_password' => 'irrelevant',
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ]);

    $response->assertRedirect('/login');

    $this->assertGuest();
});
