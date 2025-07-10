<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artist;
use Illuminate\Contracts\View\View;

final class ArtistController
{
    public function index(): View
    {
        $artists = Artist::query()
            ->orderBy('name')
            ->get();

        return view()->make('pages.artists', [
            'artists' => $artists,
        ]);
    }

    public function show(int $id): View
    {
        $artist = Artist::query()
            ->where('id', $id)
            ->firstOrFail();

        $albums = Album::query()
            ->where('artist_id', $id)
            ->orderBy('year')
            ->get();

        return view()->make('pages.artist', [
            'artist' => $artist,
            'albums' => $albums,
        ]);
    }
}
