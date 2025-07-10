<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Song;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;

final class SearchController
{
    public function form(): string
    {
        return Blade::render('components.modal', [
            'slot' => view('partials.search.form'),
        ]);
    }

    public function search(Request $request): View|string
    {
        $query = $request->string('search', '')->toString();

        if (empty($query)) {
            return '';
        }

        $artists = Artist::query()
            ->whereLike('name', "%{$query}%")
            ->limit(3)
            ->get(['id', 'name', 'image']);

        $songs = Song::query()
            ->whereLike('name', "%{$query}%")
            ->limit(3)
            ->get();

        $albums = Album::query()
            ->whereLike('name', "%{$query}%")
            ->limit(3)
            ->get();

        return view('partials.search.results', [
            'artists' => $artists,
            'songs' => $songs,
            'albums' => $albums,
        ]);
    }
}
