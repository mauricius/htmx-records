<div id="modal"
    x-data="{ show: false }" x-show="show" x-init="$nextTick(()=>show=true)"
    class="fixed top-0 left-0 bottom-0 right-0 z-50 flex items-center justify-center"
    x-transition:enter="fadeIn duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100 backdrop-blur"
    x-transition:leave="fadeOut duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    x-on:close-modal="show = false; setTimeout(() => $el.remove(), 200);"
    x-on:keyup.escape.window="$dispatch('close-modal')"
>
	<div class="absolute -z-1 top-0 bottom-0 left-0 right-0 bg-black/50 backdrop-blur" @click="$dispatch('close-modal')"></div>
	<div class="mt-[10vh] w-4/5 max-w-2xl border rounded-lg shadow-lg bg-white dark:bg-gray-800 {{ isset($padded) ? 'p-5' : 'p-0' }}"
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-90"
    >
        @isset($title)
            <h2 class="text-2xl font-bold mb-4 dark:text-gray-300">{{ $title }}</h2>
        @endisset

		{!! $slot !!}
	</div>
</div>
