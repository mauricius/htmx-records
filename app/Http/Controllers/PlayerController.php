<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Events\PlayerEvent;
use App\Models\Album;
use App\Models\Song;
use App\Models\User;
use App\Notifications\SongStarted;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Session;
use Mauricius\LaravelHtmx\Http\HtmxResponse;

final readonly class PlayerController
{
    public function song(Request $request, int $id): HtmxResponse
    {
        $song = Song::with(['album', 'artist'])
            ->findOrFail($id);

        Session::put('song', $song->id);

        /** @var User $user */
        $user = $request->user();

        $user->notify(new SongStarted($song));

        $player = view('partials.player', [
            'previous' => null,
            'current' => $song,
            'next' => null,
            'songs' => collect(),
            'playlistOpen' => false,
        ])->render();

        return (new HtmxResponse)
            ->addRenderedFragment($player)
            ->addTrigger(PlayerEvent::SongStarted->value, [
                'song_id' => $song->id,
                'album_id' => $song->album_id,
            ]);
    }

    public function album(Request $request, int $albumId, int $songId): HtmxResponse
    {
        $album = Album::with('artist', 'songs')
            ->findOrFail($albumId);

        /** @var User $user */
        $user = $request->user();

        /** @var Song $current */
        $current = $album->songs->firstWhere('id', $songId);

        $previous = $album->songs->firstWhere('number', '=', $current->number - 1);
        $next = $album->songs->firstWhere('number', '=', $current->number + 1);

        Session::put('song', $current->id);
        Session::put('album', $album->id);

        $user->notify(new SongStarted($current));

        $player = view('partials.player', [
            'previous' => $previous,
            'current' => $current,
            'next' => $next,
            'songs' => $album->songs,
            'playlistOpen' => $request->boolean('playlist-open', false),
        ])->render();

        return new HtmxResponse($player)
            ->addTrigger(PlayerEvent::SongStarted->value, [
                'song_id' => $current->id,
                'album_id' => $album->id,
            ]);
    }

    public function close(): Response
    {
        Session::forget('song');
        Session::forget('album');

        return response()->make('');
    }
}
