<?php

declare(strict_types=1);

use App\Models\Album;
use App\Models\Artist;

test('it shows the artists index page', function () {
    $artist1 = Artist::factory()->create();
    $artist2 = Artist::factory()->create();

    $response = $this->get(route('artists.index'));

    $response->assertOk();

    $response->assertSee('Artists');
    $response->assertSee($artist1->name);
    $response->assertSee($artist2->name);
});

test('it returns 404 if the artist does not exist', function () {
    $response = $this->get(route('artists.show', 9999));

    $response->assertNotFound();
});

test('it shows a single artist and their albums', function () {
    $artist = Artist::factory()->create([
        'name' => 'Savatage',
        'biography' => 'Savatage is an American heavy metal band founded by brothers Jon and Criss Oliva in 1979 in Tarpon Springs, Florida.',
    ]);

    $albums = Album::factory()
        ->count(2)
        ->for($artist)
        ->sequence(
            ['name' => 'Sirens'],
            ['name' => 'Power of the Night'],
        )
        ->create();

    $response = $this->get(route('artists.show', $artist->id));

    $response->assertOk();

    $response->assertSee('Savatage');
    $response->assertSee('Savatage is an American heavy metal band founded by brothers Jon and Criss Oliva in 1979 in Tarpon Springs, Florida.');

    $response->assertSee('Sirens');
    $response->assertSee('Power of the Night');
});
