@section('title', "{$album->name} by {$album->artist->name}")

@php
    use App\Events\PlayerEvent;
    use App\View\AssetUrls;
@endphp

<x-app-layout>
    <section>
        <div
            class="container mx-auto max-w-screen-lg px-6 lg:px-0 flex flex-col items-start md:items-end md:flex-row pt-8 pb-12">
            <div class="relative shadow-xl mr-32 w-72 md:w-auto">
                <img src="{{ AssetUrls::albumImage($album->image) }}" aria-hidden="true" width="400" height="400"
                    class="block rounded-md tag-album-cover relative z-10 bg-white"
                    style="view-transition-name: record-{{ $album->id }};" />
                <img src="{{ asset('static/images/vynil-lp.webp') }}" alt="Vinyl" width="400" height="400"
                    class="absolute top-0 opacity-0 vynil-image {{ $album->isPlaying() ? 'vynil-animation-in-spinning' : 'vynil-animation-in' }}"
                    style="view-transition-name: vinyl-{{ $album->id }};" aria-hidden="true"
                    x-on:song-playing.window="if ($event.detail.album_id === {{ $album->id }}) { $el.classList.remove('vynil-animation-in'); $el.classList.add('vynil-animation-in-spinning'); }"
                    x-on:{{ PlayerEvent::SongStarted->value }}.window="if ($event.detail.album_id === {{ $album->id }}) { $el.classList.remove('vynil-animation-in'); $el.classList.add('vynil-animation-in-spinning'); }"
                    x-on:song-paused.window="if ($event.detail.album_id === {{ $album->id }}) { $el.classList.remove('vynil-animation-in-spinning'); $el.classList.add('vynil-animation-in'); }" />
            </div>

            <div class="flex-1 flex flex-col justify-end pt-8">
                <h1>
                    <div class="text-5xl font-bold tracking-tight text-gray-900 dark:text-gray-400">{{ $album->name }}
                    </div>
                    <div class="mt-3 text-3xl dark:text-gray-500">
                        <a href="{{ route('artists.show', $album->artist->id) }}"
                            class="hover:text-pink-700 transition duration-200"
                            title="View all albums by {{ $album->artist->name }}" hx-boost="true"
                            hx-swap="outerHTML transition:true">
                            {{ $album->artist->name }}
                        </a>
                    </div>
                </h1>
                <div class="mt-2 text-lg dark:text-gray-500">{{ $album->genre }} — {{ $album->year }}</div>
                <div class="mt-3 flex">
                    @auth
                        <button type="button" @disabled($album->isPlaying()) @class([
                            'font-medium rounded-lg text-lg px-10 py-3 text-center inline-flex items-center dark:focus:ring-black mr-4',
                            'opacity-50 text-pink-600 bg-gray-100' => $album->isPlaying(),
                            'cursor-pointer text-pink-700 bg-gray-100 hover:bg-gray-200 focus-visible:ring-2 focus:outline-none' => !$album->isPlaying(),
                        ])
                            hx-get="{{ route('player.album.song.play', ['albumId' => $album->id, 'songId' => $album->songs->first()->id]) }}"
                            hx-target="#audio-player"
                            x-on:{{ PlayerEvent::SongStarted->value }}.window="$el.disabled = true;">
                            @include('icons.play')
                            <span
                                x-on:{{ PlayerEvent::SongStarted->value }}.window="$el.innerHTML = 'Playing Album'">{{ $album->isPlaying() ? 'Playing' : 'Play' }}
                                Album</span>
                        </button>
                    @else
                        <button type="button"
                            class="font-medium rounded-lg text-lg px-10 py-3 text-center inline-flex items-center dark:focus:ring-black mr-4 cursor-pointer text-pink-700 bg-gray-100 hover:bg-gray-200 focus-visible:ring-2 focus:outline-none"
                            hx-get="{{ route('login') }}" hx-target="body" hx-swap="beforeend">
                            @include('icons.play')
                            Play Album
                        </button>
                    @endauth
                </div>
            </div>
        </div>

        <div class="container mx-auto max-w-screen-lg mb-10">
            @include('components.tracklist', [
                'songs' => $album->songs,
            ])
        </div>
    </section>
</x-app-layout>
