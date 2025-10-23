<style>
    [data-transition-scope="artist-{{ $id }}"] {
        view-transition-name: artist-{{ $id }};
    }

    @layer base {
        ::view-transition-old(artist-{{ $id }}) {
            animation-duration: 180ms;
            animation-timing-function: cubic-bezier(0.76, 0, 0.24, 1);
            animation-fill-mode: both;
        }

        ::view-transition-new(artist-{{ $id }}) {
            animation-duration: 180ms;
            animation-timing-function: cubic-bezier(0.76, 0, 0.24, 1);
            animation-fill-mode: both;
        }
    }
</style>

<div class="flex flex-col">
    <a href="{{ $url }}"
        class="text-black dark:text-gray-400 hover:text-pink-700 focus-visible:ring-2 focus:outline-none focus:ring-black"
        hx-boost="true" hx-swap="outerHTML transition:true" title="View artist {{ $artist }}">
        <div class="shadow-sm hover:shadow-lg relative" data-transition-scope="artist-{{ $id }}">
            <img class="rounded-md relative z-10" src="{{ $image_url }}" alt="{{ $artist }} image" loading="lazy" width="400"
                height="400" />
        </div>
        <div class="pt-4 font-semibold">{{ $artist }}</div>
    </a>
</div>
