@php
    use App\View\AssetUrls;
@endphp

@section('title', 'Home')

<x-app-layout>
    <section class="py-8">
        <div class="px-6 lg:px-0 flex items-center flex-wrap pt-4 pb-12">
            <x-title>
                Recently Played <span class="sr-only">Albums</span>
            </x-title>

            <div class="w-full grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
                @foreach ($albums as $album)
                    @include('components.album-card', [
                        'id' => $album->id,
                        'image_url' => AssetUrls::albumImage($album->image),
                        'url' => route('albums.show', $album->id),
                        'artist' => $album->artist->name,
                        'name' => $album->name,
                    ])
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
