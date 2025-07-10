<?php

declare(strict_types=1);

use App\Models\Album;
use App\Models\Artist;
use App\Models\Song;
use App\Models\User;
use App\Notifications\SongStarted;
use Illuminate\Support\Facades\Notification;

test('it cannot play a song if the user is not logged in', function () {
    $response = $this->get(route('player.song.play', 99999));

    $response->assertRedirectToRoute('login');
});

test('it cannot play a song if it does not exist', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->get(route('player.song.play', 99999));

    $response->assertNotFound();
});

test('it can play an individual song', function () {
    $user = User::factory()->create();

    $artist = Artist::factory()->create(['name' => 'Dream Theater']);

    $album = Album::factory()
        ->for($artist)
        ->create(['name' => 'Images and Words']);

    $song = Song::factory()
        ->for($artist)
        ->for($album)
        ->create([
            'name' => 'Pull Me Under',
            'duration' => '8:14',
            'number' => 1,
        ]);

    $response = $this
        ->actingAs($user)
        ->get(route('player.song.play', $song->id));

    $response->assertOk();

    $response->assertSee('Images and Words');
    $response->assertSee('Pull Me Under');
    $response->assertSee('8:14');
    $response->assertSee('Dream Theater');
});

test('playing a song triggers the song started event', function () {
    Notification::fake();

    $user = User::factory()->create();

    $album = Album::factory()->create();

    $song = Song::factory()
        ->for($album)
        ->create();

    $response = $this
        ->actingAs($user)
        ->get(route('player.song.play', $song->id));

    $response->assertOk();

    Notification::assertSentTo($user, SongStarted::class, function ($notification, $channels) use ($song) {
        return $notification->song->is($song);
    });

    $response->assertHeader('hx-trigger', json_encode([
        'song-started' => [
            'song_id' => $song->id,
            'album_id' => $song->album_id,
        ],
    ]));
});

test('it can play a song from an album', function () {
    $user = User::factory()->create();

    $artist = Artist::factory()->create(['name' => 'Dream Theater']);

    $album = Album::factory()
        ->for($artist)
        ->create(['name' => 'Images and Words']);

    $songs = Song::factory()
        ->for($artist)
        ->for($album)
        ->count(3)
        ->sequence(
            ['name' => 'Pull Me Under', 'duration' => '8:14', 'number' => 1],
            ['name' => 'Another Day', 'duration' => '4:23', 'number' => 2],
            ['name' => 'Take the Time', 'duration' => '8:21', 'number' => 3],
        )
        ->create();

    $response = $this
        ->actingAs($user)
        ->get(route('player.album.song.play', [$album->id, $songs->first()->id]));

    $response->assertOk();

    $response->assertSeeText('Images and Words');
    $response->assertSeeText('Pull Me Under');
    $response->assertSeeText('8:14');
    $response->assertSeeText('Dream Theater');

    $response->assertSeeText('Another Day');
    $response->assertSeeText('Take the Time');
});

test('it closes the player', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->delete(route('player.close'));

    $response->assertOk();
    $response->assertContent('');
});
