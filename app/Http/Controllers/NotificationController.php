<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\View;

final class NotificationController
{
    public function index(Request $request): string
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $notifications = $user->unreadNotifications;

        return Blade::render('components.collapsible-sidebar', [
            'title' => 'Notifications',
            'slot' => view('partials.notifications', [
                'notifications' => $notifications,
            ]),
        ]);
    }

    public function delete(Request $request, string $id): Response
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $notification = $user->notifications()->find($id);

        if ($notification !== null) {
            $notification->markAsRead();

            return response('');
        }

        return response()->noContent();
    }

    public function clear(Request $request): View
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $user->unreadNotifications->each(function (DatabaseNotification $notification): void {
            $notification->markAsRead();
        });

        return view('partials.notifications', [
            'notifications' => [],
        ]);
    }
}
