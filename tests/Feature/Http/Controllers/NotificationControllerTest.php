<?php

declare(strict_types=1);

use App\Models\Artist;
use App\Models\Song;
use App\Models\User;
use App\Notifications\SongStarted;

test('it cannot show any notification if the user is not logged in', function () {
    $response = $this->get(route('notifications.index'));

    $response->assertRedirectToRoute('login');
});

test('it shows the unread notifications of the user', function () {
    $user = User::factory()->create();

    $artist = Artist::factory()->create(['name' => 'Dream Theater']);

    $song = Song::factory()
        ->for($artist)
        ->create([
            'name' => 'Pull Me Under',
        ]);

    $user->notify(new SongStarted($song));

    $response = $this->actingAs($user)
        ->get(route('notifications.index'));

    $response->assertOk();

    $response->assertSeeText('Notifications');
    $response->assertSeeText('Song Started');
    $response->assertSeeText('The song Pull Me Under by Dream Theater has started playing.');
});

test('it can delete a single notification', function () {
    $user = User::factory()->create();

    $song = Song::factory()->create();

    $user->notify(new SongStarted($song));

    $notificationId = $user->unreadNotifications->first()->id;

    $response = $this->actingAs($user)
        ->delete(route('notifications.delete', $notificationId));

    $response->assertOk();

    $this->assertCount(0, $user->fresh()->unreadNotifications);
});

test('it returns no content when trying to delete a non existing notification', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->delete(route('notifications.delete', 'non-existing-id'));

    $response->assertNoContent();
});

test('it can mark all notifications as read', function () {
    $user = User::factory()->create();

    $song1 = Song::factory()->create();
    $song2 = Song::factory()->create();

    $user->notify(new SongStarted($song1));
    $user->notify(new SongStarted($song2));

    $this->assertCount(2, $user->unreadNotifications);

    $response = $this->actingAs($user)
        ->delete(route('notifications.clear'));

    $response->assertOk();

    $this->assertCount(0, $user->fresh()->unreadNotifications);
});
