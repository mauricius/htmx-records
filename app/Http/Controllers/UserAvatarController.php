<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

final class UserAvatarController
{
    public function update(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $path = $request->file('avatar')->store(
            'avatars',
            'public'
        );

        if ($path === false) {
            return response()->json(['error' => 'Failed to upload avatar'], 500);
        }

        if ($user->avatar) {
            $filename = basename((string) $user->avatar);

            Storage::disk('public')->delete('avatars/'.$filename);
        }

        $path = Storage::url($path);

        $user->avatar = $path;
        $user->save();

        return response()->json([
            'url' => asset($path),
        ]);
    }
}
