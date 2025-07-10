<?php

declare(strict_types=1);

use App\Models\Album;
use App\Models\Artist;
use App\Models\Song;

test('the search modal can be rendered', function () {
    $response = $this->get(route('search.form'));

    $response->assertOk();
});

test('search results can include artists', function () {
    Artist::factory()->create(['name' => 'Savatage']);

    $response = $this->get(route('search', [
        'search' => 'sava',
    ]));

    $response->assertOk();

    $response->assertSeeText('Artists');
    $response->assertSeeText('Savatage');
});

test('search results can include albums', function () {
    $artist = Artist::factory()->create(['name' => 'Savatage']);

    Album::factory()
        ->for($artist)
        ->create([
            'name' => 'Streets: A Rock Opera',
        ]);

    $response = $this->get(route('search', [
        'search' => 'rock',
    ]));

    $response->assertOk();

    $response->assertSeeText('Albums');
    $response->assertSeeText('Streets: A Rock Opera');
});

test('search results can include songs', function () {
    $artist = Artist::factory()->create(['name' => 'Savatage']);

    $album = Album::factory()
        ->for($artist)
        ->create([
            'name' => 'Streets: A Rock Opera',
        ]);

    Song::factory()
        ->for($artist)
        ->for($album)
        ->create([
            'name' => 'Jesus Saves',
        ]);

    $response = $this->get(route('search', [
        'search' => 'save',
    ]));

    $response->assertOk();

    $response->assertSeeText('Songs');
    $response->assertSeeText('Jesus Saves');
});

test('search returns empty response if query is empty', function () {
    $response = $this->get(route('search', [
        'search' => '',
    ]));

    $response->assertOk();

    $this->assertSame('', $response->getContent());
});

test('search is case insensitive', function () {
    Artist::factory()->create(['name' => 'Savatage']);

    $response = $this->get(route('search', [
        'search' => 'SAVA',
    ]));

    $response->assertOk();

    $response->assertSeeText('Artists');
    $response->assertSeeText('Savatage');
});

test('it should return empty results if nothing is found', function () {
    $response = $this->get(route('search', [
        'search' => 'nothing',
    ]));

    $response->assertOk();

    $response->assertDontSeeText('Artists');
    $response->assertDontSeeText('Albums');
    $response->assertDontSeeText('Songs');

    $response->assertSeeText('No results found');
});
