<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use Illuminate\Validation\Rules\Password;
use Mauricius\LaravelHtmx\Http\HtmxResponse;

final class PasswordController
{
    /**
     * Update the user's password.
     */
    public function update(Request $request): HtmxResponse
    {
        $validator = Validator::make($request->all(), [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        if ($validator->fails()) {
            return (new HtmxResponse)->renderFragment(
                view: 'pages.profile.partials.update-password-form',
                fragment: 'password-form',
                data: [
                    'errors' => $validator->errors(),
                    'input' => [],
                ]
            );
        }

        /** @var User $user */
        $user = $request->user();

        $user->update([
            'password' => Hash::make($request->string('password')->toString()),
        ]);

        return (new HtmxResponse)->renderFragment(
            view: 'pages.profile.partials.update-password-form',
            fragment: 'password-form',
            data: [
                'errors' => new MessageBag,
                'status' => 'password-updated',
            ]
        );
    }
}
