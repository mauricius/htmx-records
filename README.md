# HTMX Records

👉🏽 [Live Demo](https://htmx-records.mauriziobonani.com/)

## About

HTMX Records is an attempt to write a SPA-like application without using any modern frontend framework nor any [npm](https://www.npmjs.com/) package.

The tech stack is fairly simple and is known with the acronym [HALT stack](https://haltstack.dev/): [HTMX](https://htmx.org/), [AlpineJS](https://alpinejs.dev/), [Laravel](https://laravel.com/), and [Tailwind CSS](https://tailwindcss.com/).

The inspiration from this application came after noticing the wonderful [Astro Records demo](https://astro-records.pages.dev/) by [Maxi Ferreira](https://twitter.com/charca). I wanted to see if I was able to replicate it and add other functionalities without using any frontend framework, as I fairly believe that [the state of modern frontend is broken](https://htmx.org/essays/you-cant/).

It does not rely on `npm` other than for compiling the Tailwind stylesheet. Both AlpineJs and HTMX are loaded from the CDN.

It shows how easy is to implement some UI patterns without [relying too much on JavaScript](https://www.jonoalderson.com/conjecture/its-time-for-modern-css-to-kill-the-spa/).

- Smooth page navigation thank to `hx-boost` and CSS Transitions/View Transition API
- Persistent islands across navigation using `hx-preserve`
- Light/Dark mode thank to Tailwind classes and AlpineJs
- Realtime notifications thank to DOM Events
- Music Player, Modals, Sliding Panels, Search function all implemented with HTMX and a bit of CSS
- The [bfcache](https://web.dev/articles/bfcache) just works

## Getting Started

1. Clone this repository and install dependencies with `composer install`
2. Migrate the database with `php artisan db:migrate`
2. Seed the database with `php artisan db:seed`
4. Compile the Tailwind stylesheet with `npm run watch`
5. Start the project locally with Herd or whatever you use to run PHP projects (a [Lando](https://lando.dev/) file is already included)
6. Have fun! ✨
