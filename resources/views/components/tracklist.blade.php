<ul class="text-xl" aria-label="Tracklist">
    @foreach ($songs as $i => $song)
        <li class="first:border-t border-b">
            <button
                type="button"
                class="hover:bg-gray-100 text-gray-500 dark:hover:bg-gray-900 focus-visible:ring-2 focus:outline-none focus:ring-black cursor-pointer px-6 py-4 flex basis grow w-full items-center"
                @auth
                    hx-get="{{ route('player.song.play', $song->id) }}"
                    hx-target="#audio-player"
                @else
                    hx-get="{{ route('login') }}"
                    hx-target="body"
                    hx-swap="beforeend"
                @endauth
            >
                <span class="dark:text-gray-400 w-8 mr-2 flex items-center justify-center">
                    @if ($song->isPlaying())
                        @include('icons.pause')
                    @else
                        {{ $song->number }}
                    @endif
                </span>
                <span class="sr-only"> - </span>
                <span class="font-medium">{{ $song->name }}</span>
                <span class="sr-only"> - </span>
                <span class="dark:text-gray-400 ml-auto">{{ $song->duration }}</span>
            </button>
        </li>
    @endforeach
</ul>
