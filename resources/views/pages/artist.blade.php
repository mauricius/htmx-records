@php
    use App\View\AssetUrls;
@endphp

@section('title', $artist->name)

<x-app-layout>
    <section>
        <div class="mx-auto max-w-screen-lg px-6 lg:px-0 flex flex-col items-start md:flex-row pt-8 pb-12">
            <div class="shadow-xl sm:mr-16 md:w-auto">
                <img src="{{ asset('static/images/artists/' . $artist->image) }}" aria-hidden="true" width="400" height="400"
                    class="block rounded-md relative z-10 bg-white"
                    style="view-transition-name: artist-{{ $artist->id }};" />
            </div>

            <div class="w-full sm:w-1/2">
                <h1 class="text-5xl font-bold tracking-tight text-gray-900 dark:text-gray-400">
                    {{ $artist->name }}
                </h1>
                <p class="mt-12 dark:text-gray-300">{{ $artist->biography }}</p>

                @if ($artist->bandcamp)
                    <x-buttons.bandcamp-button :href="$artist->bandcamp" target="_blank" rel="noopener" class="mt-6 w-full" />
                @endif
            </div>
        </div>

        <div class="mx-auto max-w-screen-lg px-6 lg:px-0 flex items-center flex-wrap pt-4 pb-12">
            <x-title as="h2">
                Albums
            </x-title>
            <div class="w-full grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
                @foreach ($albums as $album)
                    @include('components.album-card', [
                        'id' => $album->id,
                        'image_url' => AssetUrls::albumImage($album->image),
                        'url' => route('albums.show', $album->id),
                        'artist' => $artist->name,
                        'name' => $album->name,
                    ])
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
