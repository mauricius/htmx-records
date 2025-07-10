<style>
    .htmx-indicator {
        opacity: 0;
    }

    #search-loading.htmx-request ~ svg {
        display: none;
    }
</style>
<div class="relative">
    <div class="relative p-4 border-b border-gray-200 dark:border-neutral-700">
        <div class="relative">
            <label for="search" class="sr-only">Search input</label>
            <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-3.5">
                <span id="search-loading" class="htmx-indicator absolute w-4 h-4 border-2 border-pink-500 border-b-transparent rounded-full box-border animate-spin"></span>

                <svg class="shrink-0 size-4 text-gray-400 dark:text-white/60" xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.3-4.3"></path>
                </svg>
            </div>
            <input id="search" type="search" name="search"
                class="py-2.5 py-3 ps-10 pe-4 block w-full border-gray-300 rounded-lg sm:text-sm focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-pink-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-gray-500 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                placeholder="Search for something" autofocus="" hx-get="{{ route('search') }}" hx-indicator="#search-loading"
                hx-trigger="input changed delay:500ms" hx-target="#search-results" hx-swap="innertHTML" autocomplete="off" />
        </div>
    </div>

    <div id="search-results" class="h-64 overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-track]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500">

    </div>
</div>
