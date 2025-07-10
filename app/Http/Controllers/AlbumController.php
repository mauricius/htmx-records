<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Contracts\View\View;

final class AlbumController
{
    public function index(): View
    {
        $albums = Album::with('artist')
            ->orderBy('year')
            ->paginate(12);

        return view('pages.albums', ['albums' => $albums]);
    }

    public function show(int $id): View
    {
        $album = Album::with(['artist', 'songs'])
            ->findOrFail($id);

        return view('pages.album', ['album' => $album]);
    }
}
