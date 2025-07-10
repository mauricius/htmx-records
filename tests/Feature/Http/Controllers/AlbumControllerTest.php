<?php

declare(strict_types=1);

use App\Models\Album;
use App\Models\Artist;
use App\Models\Song;

test('it shows the albums index page', function () {
    $artist = Artist::factory()->create([
        'name' => 'Savatage',
    ]);

    Album::factory()
        ->count(3)
        ->for($artist)
        ->sequence(
            ['name' => 'Hall of the Mountain King'],
            ['name' => 'Gutter Ballet'],
            ['name' => 'Streets: A Rock Opera'],
        )
        ->create();

    $response = $this->get(route('albums.index'));

    $response->assertOk();

    $response->assertSeeText('Albums');

    $response->assertSeeText('Hall of the Mountain King');
    $response->assertSeeText('Gutter Ballet');
    $response->assertSeeText('Streets: A Rock Opera');
});

test('it shows a single album page', function () {
    $artist = Artist::factory()->create([
        'name' => 'Savatage',
    ]);

    $album = Album::factory()->for($artist)->create([
        'name' => 'Hall of the Mountain King',
        'year' => 1987,
        'genre' => 'Heavy Metal',
    ]);

    Song::factory()
        ->count(2)
        ->for($album)
        ->for($artist)
        ->sequence(
            ['name' => 'Prelude to Madness', 'duration' => '3:13', 'number' => 5],
            ['name' => 'Hall of the Mountain King', 'duration' => '5:35', 'number' => 6],
        )
        ->create();

    $response = $this->get(route('albums.show', $album->id));

    $response->assertOk();

    $response->assertSeeText('Hall of the Mountain King');
    $response->assertSeeText('Savatage');
    $response->assertSeeText('Heavy Metal');
    $response->assertSeeText('1987');

    $response->assertSeeText('Prelude to Madness');
    $response->assertSeeText('3:13');

    $response->assertSeeText('Hall of the Mountain King');
    $response->assertSeeText('5:35');
});

test('returns 404 if album does not exist', function () {
    $response = $this->get(route('albums.show', 99999));

    $response->assertNotFound();
});
