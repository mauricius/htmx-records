<nav class="w-full border-b bg-white sticky z-30" id="page-header" style="view-transition-name: header;">
    <div class="w-full container mx-auto max-w-screen-lg px-6 lg:px-0 flex flex-wrap items-center mt-0 py-4"
        hx-boost="true" hx-swap="outerHTML transition:true">
        <div>
            <a class="flex items-center tracking-tight no-underline hover:no-underline focus-visible:ring-2 focus:outline-none focus:ring-black font-bold text-black text-xl"
                href="{{ route('index') }}">
                <x-application-logo class="w-12 h-12 fill-current text-pink-700" />

                <span class="ml-2">{{ config('app.name', 'Laravel') }}</span>
            </a>
        </div>
        <div class="flex flex-1 items-center">
            <div class="flex gap-6">
                <a href="{{ route('index') }}"
                    class="{{ request()->routeIs('index') ? 'text-pink-700' : 'text-black' }} font-medium hover:text-pink-700 focus-visible:ring-2 focus:outline-none focus:ring-black transition-colors duration-150">
                    Home
                </a>
                <a href="{{ route('artists.index') }}"
                    class="{{ request()->routeIs('artists*') ? 'text-pink-700' : 'text-black' }} font-medium hover:text-pink-700 focus-visible:ring-2 focus:outline-none focus:ring-black transition-colors duration-150">
                    Artists
                </a>
                <a href="{{ route('albums.index') }}"
                    class="{{ request()->routeIs('albums*') ? 'text-pink-700' : 'text-black' }} font-medium hover:text-pink-700 focus-visible:ring-2 focus:outline-none focus:ring-black transition-colors duration-150">
                    Albums
                </a>
            </div>
            <div class="relative ml-auto">
                <input type="search" name="search" placeholder="Search..." hx-get="{{ route('search') }}"
                    hx-trigger="input changed delay:500ms" hx-target="#search-results" hx-swap="innertHTML"
                    autocomplete="off"
                    class="w-48 lg:w-72 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition" />
                <div id="search-results"></div>
            </div>
        </div>
    </div>
</nav>
