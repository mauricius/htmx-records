@php
    use App\Events\PlayerEvent;
@endphp

<nav x-data="{ open: false }" class="bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-700 shadow-md dark:shadow-gray-400/50 z-11"
    hx-boost="true" hx-swap="outerHTML transition:true">
    <!-- Primary Navigation Menu -->
    <div class="max-w-screen-lg mx-auto px-4 sm:px-6 lg:px-0">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center group">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200 transition-transform duration-600 group-hover:animate-spin" />
                        <span class="ml-2 text-gray-800 dark:text-gray-200">{{ config('app.name', 'Laravel') }}</span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                        Home
                    </x-nav-link>
                    <x-nav-link :href="route('artists.index')" :active="request()->routeIs('artists*')">
                        Artists
                    </x-nav-link>
                    <x-nav-link :href="route('albums.index')" :active="request()->routeIs('albums*')">
                        Albums
                    </x-nav-link>

                    <button
                        class="cursor-pointer my-4 whitespace-nowrap rounded-md ring-gray-300 h-8 px-2 items-center flex-1 flex -ml-2 bg-gray-100 dark:bg-gray-600 focus:outline-none dark:ring-gray-700 dark:text-gray-300 hidden md:flex"
                        aria-label="Search" hx-trigger="click, keydown[ctrlKey&&key=='k'] from:body"
                        hx-get="{{ route('search.form') }}" hx-target="body" hx-swap="beforeend"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="font-bold opacity-60 w-6"
                            style="stroke-width:20px" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <div class="flex items-center w-full ml-3 space-x-3">
                            <div class="opacity-70">Search</div>
                            <div class="flex space-x-2">
                                <abbr
                                    class="text-sm rounded opacity-60 no-underline leading-tight font-mono font-bold border-gray-300 border bg-gray-100 appearance-none dark:border-0 dark:bg-gray-800 px-2">Ctrl</abbr>
                                <abbr
                                    class="text-sm rounded opacity-60 no-underline leading-tight font-mono font-bold border-gray-300 border bg-gray-100 appearance-none dark:border-0 dark:bg-gray-800 px-2">K</abbr>
                            </div>
                        </div>
                    </button>
                </div>
            </div>

            <div class="flex gap-2 items-center" x-data="darkmode">
                <button
                    id="darkmode-toggle"
                    class="cursor-pointer p-[6px] max-w-max justify-center font-medium items-center shrink-0 flex gap-2 ease-in-out appearance-none active:opacity-100 duration-300 whitespace-nowrap hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-gray-400 transition-all rounded"
                    type="button"
                    aria-label="Switch color mode"
                    title="Switch color mode"
                    @click="toggle"
                    hx-preserve="true"
                >
                    <template x-if="enabled">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            width="22" height="22" style="transform-origin: 50% 50% 0px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"
                                style="transform: none; transform-origin: 50% 50%; transform-box: fill-box;"></path>
                        </svg>
                    </template>

                    <template x-if="!enabled">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 50" width="22" height="22"
                            style="opacity: 0.8;">
                            <path
                                d="M 43.81 29.354 C 43.688 28.958 43.413 28.626 43.046 28.432 C 42.679 28.238 42.251 28.198 41.854 28.321 C 36.161 29.886 30.067 28.272 25.894 24.096 C 21.722 19.92 20.113 13.824 21.683 8.133 C 21.848 7.582 21.697 6.985 21.29 6.578 C 20.884 6.172 20.287 6.022 19.736 6.187 C 10.659 8.728 4.691 17.389 5.55 26.776 C 6.408 36.163 13.847 43.598 23.235 44.451 C 32.622 45.304 41.28 39.332 43.816 30.253 C 43.902 29.96 43.9 29.647 43.81 29.354 Z"
                                fill="currentColor"
                                style="transform: none; transform-origin: 50% 50%; transform-box: fill-box;"></path>
                        </svg>
                    </template>
                </button>

                @auth
                    <button
                        id="bell"
                        class="p-[6px] border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150 cursor-pointer"
                        x-on:{{ PlayerEvent::SongStarted->value }}.window="$el.classList.add('bell'); setTimeout(() => $el.classList.remove('bell'), 4000);"
                        title="Notifications"
                        hx-get="{{ route('notifications.index') }}" hx-target="body" hx-swap="beforeend"
                    >
                        <svg class="h-5 w-5 fill-current" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 20 20">
                            <path
                                d="M10 2a6 6 0 00-6 6v2.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 10.586V8a6 6 0 00-6-6zm1 15a1 1 0 11-2 0h2z" />
                        </svg>
                    </button>

                    <div class="hidden sm:flex sm:items-center sm:ms-6">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150 cursor-pointer"
                                >
                                    <img x-on:avatar-updated.camel.window="$el.src = $event.detail"
                                        src="{{ Auth::user()->getAvatarUrl() }}" alt="{{ Auth::user()->name }}"
                                        class="h-8 w-8 rounded-full object-cover"
                                    />

                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')">
                                    Profile
                                </x-dropdown-link>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                        this.closest('form').submit();">
                                        Log Out
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        class="cursor-pointer inline-flex items-center my-3 border border-pink-400 px-4 py-2 bg-white dark:bg-gray-800 border rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150"
                        title="Login" hx-boost="false">
                        Login
                    </a>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                Home
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('artists.index')" :active="request()->routeIs('artists*')">
                Artists
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('albums.index')" :active="request()->routeIs('albums*')">
                Albums
            </x-responsive-nav-link>
        </div>

        @auth
        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()?->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()?->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
        @endauth
    </div>
</nav>
