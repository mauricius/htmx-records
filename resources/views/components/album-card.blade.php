<style>
    [data-transition-scope="record-{{ $id }}"] {
        view-transition-name: record-{{ $id }};
    }

    @layer base {
        ::view-transition-old(record-{{ $id }}) {
            animation-duration: 180ms;
            animation-timing-function: cubic-bezier(0.76, 0, 0.24, 1);
            animation-fill-mode: both;
        }

        ::view-transition-new(record-{{ $id }}) {
            animation-duration: 180ms;
            animation-timing-function: cubic-bezier(0.76, 0, 0.24, 1);
            animation-fill-mode: both;
        }
    }
</style>

<div class="flex flex-col">
    <a href="{{ $url }}"
        class="text-black dark:text-gray-400 hover:text-pink-700 focus-visible:ring-2 focus:outline-none focus:ring-black"
        title="View album {{ $name }} by {{ $artist }}"
        hx-boost="true" hx-swap="outerHTML transition:true">
        <div class="shadow-sm hover:shadow-lg relative" data-transition-scope="record-{{ $id }}">
            <img class="rounded-md relative z-10" src="{{ $image_url }}"
                alt="{{ $artist }} - {{ $name }} album cover" loading="lazy" width="400" height="400" />
        </div>
        <div class="pt-4 font-semibold">{{ $name }}</div><span class="sr-only"> by</span>
        <div class="pt-1 text-gray-700 dark:text-gray-500">{{ $artist }}</div>
    </a>
</div>
