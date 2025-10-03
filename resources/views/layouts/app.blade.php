<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') | {{ config('app.name', 'Laravel') }}</title>

    <meta
        name="description"
        content="HTMX Records is a music streaming platform that allows you to listen to your favorite albums and artists. Discover new music, create playlists, and enjoy a seamless listening experience." />

    @include('partials.favicons')

    <style>
        @view-transition {
            navigation: auto; /* enabled! */
        }

        main {
            scrollbar-gutter: stable both-edges;
        }
    </style>

    <link rel="stylesheet" href="{{ asset('assets/css/output.css?v=' . config('assets.css_hash')) }}" />
    <script src="https://unpkg.com/htmx.org@2.0.6/dist/htmx.min.js" crossorigin="anonymous" integrity="sha256-tnaO7U86+Ftzp1BUcBvWDhfKxxiu8rf2slTl4OIEVhY="></script>
    <script src="https://cdn.jsdelivr.net/npm/htmx-ext-head-support@2.0.2" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/alpinejs@3.15.0/dist/cdn.min.js" defer crossorigin="anonymous" integrity="sha256-4EHxtjnR5rL8JzbY12OKQJr81ESm7JBEb49ORPo29AY="></script>

    @stack('head')
</head>

<body
    hx-ext="head-support"
    hx-headers='{"X-CSRF-TOKEN": "{{ csrf_token() }}"}'
    class="bg-white dark:bg-gray-800 text-gray-600 font-sans overflow-hidden antialiased"
>
    <div class="wrapper flex flex-col h-screen" x-data="{ sidebarOpen: false }">
        @include('partials.navigation')

        <main class="flex flex-col flex-1 overflow-auto">
            <div id="slot" class="container grow mx-auto max-w-screen-lg">
                {{ $slot }}
            </div>

            @include('partials.footer')
        </main>

        <div id="audio-player" hx-preserve="true"></div>
    </div>

    @if (app()->environment('local'))
        @include('scripts.error_modal')
    @endif

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('darkmode', () => ({
                enabled: (localStorage.getItem('theme') === 'dark') || localStorage.setItem('theme', 'light'),

                init() {
                    if (this.enabled) {
                        document.documentElement.classList.add('dark');
                    }
                },

                toggle() {
                    this.enabled = ! this.enabled;

                    if (this.enabled) {
                        localStorage.theme = 'dark';

                        document.documentElement.classList.add('dark');
                    } else {
                        localStorage.theme = 'light';

                        document.documentElement.classList.remove('dark');
                    }
                },
            }));
        });
    </script>
</body>

</html>
