@php
    use App\View\AssetUrls;
    /** @var Collection $songs */
@endphp

<div
x-data="{
    playing: false,
    progress: 0,
    time: 0,
    playlistOpen: {{ $playlistOpen ? 'true' : 'false' }},
}"
x-init="$refs.player.addEventListener('timeupdate', () => {
    if ($refs.player) {
        let s = Math.floor($refs.player.currentTime);
        progress = ($refs.player.currentTime / $refs.player.duration) * 100 || 0;
        time = (s - (s %= 60)) / 60 + (9 < s ? ':' : ':0') + s;
    }
});

$refs.player.addEventListener('play', () => {
    document.body.dispatchEvent(new CustomEvent('song-playing', {
        detail: { song_id: {{ $current->id }}, album_id: {{ $current->album_id }} },
        bubbles: true,
    }));
});
$refs.player.addEventListener('pause', () => {
    document.body.dispatchEvent(new CustomEvent('song-paused', {
        detail: { song_id: {{ $current->id }}, album_id: {{ $current->album_id }} },
        bubbles: true,
    }));
});

$refs.player.addEventListener('ended', () => {
    @if($songs->isNotEmpty() && $next)
    htmx.find('#next').click();
    @else
    this.playing = false;
    @endif
});

$refs.player.play();"
hx-include="[name='playlist-open']"
>
    <input type="hidden" name="playlist-open" x-model="playlistOpen" />
    <div
        class="bg-white border-gray-100 dark:bg-gray-900 dark:border-pink-500 border-t p-2 sm:p-10 lg:p-4 xl:px-10 xl:pt-8">
        <div class="flex items-center space-x-4">
            <img src="{{ AssetUrls::albumImage($current->album->image) }}"
                alt="{{ $current->artist->name }} - {{ $current->album->name }} album cover" width="88" height="88"
                class="flex-none rounded-lg" loading="lazy" />
            <div class="min-w-0 space-y-1 font-semibold" hx-boost="true">
                <p class="text-pink-500 dark:text-pink-400 text-sm leading-6">
                    <a href="{{ route('albums.show', $current->album->id) }}">{{ $current->album->name }}</a>
                </p>
                <h2 class="text-slate-500 dark:text-slate-400 text-sm leading-6 truncate">
                    {{ $current->name }}
                </h2>
                <p class="text-slate-900 dark:text-slate-50 text-lg">
                    <a href="{{ route('artists.show', $current->artist->id) }}">{{ $current->artist->name }}</a>
                </p>
            </div>
            <div class="flex-auto space-y-2">
                <div class="relative">
                    <div class="cursor-pointer bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden" @click="
                        if ($refs.player.duration) {
                            const rect = $event.currentTarget.getBoundingClientRect();
                            const x = $event.clientX - rect.left;
                            const percent = x / rect.width;
                            $refs.player.currentTime = percent * $refs.player.duration;
                        }
                    ">
                        <div class="bg-pink-500 dark:bg-pink-400 h-2 transition-width duration-300 ease-in-out"
                            role="progressbar" aria-label="music progress" x-bind:style="{ width: progress + '%' }"></div>
                    </div>
                    <div class="ring-pink-500 dark:ring-pink-400 ring-2 absolute top-1/2 w-4 h-4 -mt-2 -ml-2 flex items-center justify-center bg-white rounded-full shadow transition-left duration-300 ease-in-out"
                        x-bind:style="{ left: progress + '%' }">
                        <div
                            class="w-1.5 h-1.5 bg-pink-500 dark:bg-pink-400 rounded-full ring-1 ring-inset ring-slate-900/5">
                        </div>
                    </div>
                </div>
                <div class="flex justify-between text-sm leading-6 font-medium tabular-nums">
                    <div class="text-pink-500 dark:text-slate-100" x-text="time"></div>
                    <div class="text-slate-500 dark:text-slate-400">{{ $current->duration }}</div>
                </div>
            </div>
        </div>

        <audio x-ref="player">
            <source src="{{ $current->songUrl() }}" type="audio/mpeg">
        </audio>
    </div>
    <div class="bg-slate-100 dark:bg-gray-800 rounded-b-xl flex items-center">
        <div class="flex-auto flex items-center justify-evenly">
            <button
                @disabled($songs->isEmpty())
                @if ($songs->isNotEmpty())
                    @click="playlistOpen = !playlistOpen"
                    aria-label="Show playlist"
                    title="Show playlist"
                    :aria-expanded="playlistOpen"
                @endif
                @class([
                    'opacity-50 cursor-not-allowed' => $songs->isEmpty(),
                    'opacity-100 cursor-pointer hover:text-pink-700' => $songs->isNotEmpty(),
                    'hidden sm:block lg:hidden xl:block',
                ])
                :class="{ 'text-pink-500': playlistOpen, 'text-gray-500 dark:text-gray-400': !playlistOpen }"
                type="button"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M4 6h16M4 12h16M4 18h7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            @include('partials.player.previous-button')

            @include('partials.player.rewind-button')
        </div>

        <button type="button"
            class="bg-white dark:bg-gray-300 text-slate-900 dark:text-slate-700 hover:text-pink-700 flex-none -my-2 mx-auto w-20 h-20 rounded-full ring-1 ring-slate-900/5 shadow-md flex items-center justify-center cursor-pointer focus:outline-none focus-visible:ring-2 focus:ring-pink-500 transition"
            @click="$refs.player.paused ? $refs.player.play() : $refs.player.pause(); playing = !playing" title="Play/Pause">
            <template x-if="playing">
                <svg width="30" height="32" fill="currentColor">
                    <path d="M6 4v24l20-12L6 4Z" />
                </svg>
            </template>

            <template x-if="!playing">
                <svg width="30" height="32" fill="currentColor">
                    <rect x="6" y="4" width="4" height="24" rx="2" />
                    <rect x="20" y="4" width="4" height="24" rx="2" />
                </svg>
            </template>
        </button>

        <div class="flex-auto flex items-center justify-evenly">
            @include('partials.player.skip-button')

            @include('partials.player.next-button')

            @include('partials.player.close-button')
        </div>
    </div>

    <div
        x-show="playlistOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-8"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-8"
        class="right-4 top-16 z-30 w-full max-h-96 overflow-y-auto bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 shadow-lg"
    >
    <ul>
        @foreach($songs as $song)
            <li
                @class([
                    'bg-pink-100 dark:bg-pink-900/30' => $song->id === $current->id,
                    'cursor-pointer flex items-center gap-3 px-4 py-2 hover:bg-pink-50 dark:hover:bg-slate-700 transition'
                ])
                @if ($song->id !== $current->id)
                    hx-get="{{ route('player.album.song.play', ['albumId' => $song->album_id, 'songId' => $song->id]) }}"
                    hx-target="#audio-player"
                @endif
            >
                <img
                    src="{{ AssetUrls::albumImage($song->album->image) }}"
                    alt="{{ $song->artist->name }} - {{ $song->album->name }} album cover"
                    class="w-12 h-12 rounded bg-slate-100 flex-none" loading="lazy"
                />
                <div class="min-w-0 flex-1">
                    <span class="block text-pink-500 dark:text-pink-400 font-semibold truncate">
                        {{ $song->name }}
                    </span>
                    <span class="block text-slate-500 dark:text-slate-400 text-xs truncate">
                        {{ $song->artist->name }} &middot; {{ $song->album->name }}
                    </span>
                </div>
                @if($song->id !== $current->id)
                    <span class="ml-2 text-pink-500" title="Click to play">
                        <svg width="20" height="20" fill="currentColor">
                            <path d="M6 4v12l10-6-10-6Z"/>
                        </svg>
                    </span>
                @else
                    <span class="ml-2 text-green-500" title="Now playing">
                        <svg width="20" height="20" fill="currentColor">
                            <circle cx="10" cy="10" r="5"/>
                        </svg>
                    </span>
                @endif
            </li>
        @endforeach
    </ul>
</div>
