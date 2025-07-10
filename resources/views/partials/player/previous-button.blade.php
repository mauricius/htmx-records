<button
    type="button"
    aria-label="Previous"
    @disabled($songs->isEmpty() || !$previous)
    @class([
        'opacity-50 cursor-not-allowed' => $songs->isEmpty() || !$previous,
        'opacity-100 cursor-pointer hover:text-pink-700' => $songs->isNotEmpty() && $previous,
        'hidden sm:block lg:hidden xl:block dark:text-gray-400',
    ])
    @if ($songs->isNotEmpty() && $previous)
        title="{{ $previous->name }}"
        hx-get="{{ route('player.album.song.play', ['albumId' => $previous->album_id, 'songId' => $previous->id]) }}"
        hx-target="#audio-player"
    @endif
>
    <svg width="24" height="24" fill="none">
        <path d="m10 12 8-6v12l-8-6Z" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round" />
        <path d="M6 6v12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
</button>
