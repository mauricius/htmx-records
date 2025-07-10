<button
    id="next"
    type="button"
    aria-label="Next"
    @disabled($songs->isEmpty() || !$next)
    @class([
        'opacity-50 cursor-not-allowed' => $songs->isEmpty() || !$next,
        'opacity-100 cursor-pointer hover:text-pink-700' =>
            $songs->isNotEmpty() && $next,
        'hidden sm:block lg:hidden xl:block dark:text-gray-400',
    ])
    @if ($songs->isNotEmpty() && $next)
        title="{{ $next->name }}"
        hx-get="{{ route('player.album.song.play', ['albumId' => $next->album_id, 'songId' => $next->id]) }}"
        hx-target="#audio-player"
    @endif
>
    <svg width="24" height="24" fill="none">
        <path d="M14 12 6 6v12l8-6Z" fill="currentColor" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round" />
        <path d="M18 6v12" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round" />
    </svg>
</button>
