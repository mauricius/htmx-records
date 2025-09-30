@php
    use App\View\AssetUrls;
@endphp

@section('title', 'Artists')

<x-app-layout>
    <section class="py-8">
        <div class="container mx-auto max-w-screen-lg px-6 lg:px-0 flex items-center flex-wrap pt-4 pb-12">
            <x-title>
                Artists
            </x-title>

            <div class="w-full grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
                @foreach ($artists as $artist)
                    @include('components.artist-card', [
                        'id' => $artist->id,
                        'image_url' => AssetUrls::artistImage($artist->image),
                        'url' => route('artists.show', $artist->id),
                        'artist' => $artist->name,
                        'name' => $artist->name,
                    ])
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
