@php
    use App\View\AssetUrls;
@endphp

@if (count($artists) || count($albums) || count($songs))
    <ul class="rounded-b-lg overflow-hidden top-full" role="listbox" hx-boost="true">
        @if (count($artists))
            <li class="px-4 py-2 text-xs font-semibold text-gray-400 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 cursor-default select-none">Artists</li>
            @foreach ($artists as $artist)
                <x-search.result-item :href="route('artists.show', $artist->id)" :name="$artist->name" :image="AssetUrls::artistImage($artist->image)" />
            @endforeach
        @endif

        @if (count($albums))
            <li class="px-4 py-2 text-xs font-semibold text-gray-400 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 cursor-default select-none">Albums</li>
            @foreach ($albums as $album)
                <x-search.result-item :href="route('albums.show', $album->id)" :name="$album->name" :image="AssetUrls::albumImage($album->image)" />
            @endforeach
        @endif

        @if (count($songs))
            <li class="px-4 py-2 text-xs font-semibold text-gray-400 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 cursor-default select-none">Songs</li>
            @foreach ($songs as $song)
                <x-search.result-item :href="route('albums.show', $song->album_id)" :name="$song->name" :image="AssetUrls::albumImage($song->album->image)" />
            @endforeach
        @endif
    </ul>
@else
    <div class="p-4 text-center text-gray-500 dark:text-gray-400">
        No results found.
    </div>
@endif
