<?php

declare(strict_types=1);

use App\Models\Album;
use App\Models\Artist;

test('home page can be rendered', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertSee('Recently Played');
});

test('home page displays random albums', function () {
    $artist1 = Artist::factory()->create(['name' => 'Savatage']);

    Album::factory()
        ->for($artist1)
        ->create([
            'name' => 'Streets: A Rock Opera',
        ]);

    $artist2 = Artist::factory()->create(['name' => 'Dream Theater']);

    Album::factory()
        ->for($artist2)
        ->create([
            'name' => 'Images and Words',
        ]);

    $response = $this->get(route('home'));

    $response->assertOk();

    $response->assertSeeText('Recently Played');

    $response->assertSeeText('Savatage');
    $response->assertSeeText('Streets: A Rock Opera');

    $response->assertSeeText('Dream Theater');
    $response->assertSeeText('Images and Words');
});
