<div
    id="sidebar"
    class="fixed top-0 left-0 bottom-0 right-0 z-50"
    x-data="{ show: false }" x-show="show" x-init="$nextTick(() => show = true)"
    x-on:close-sidebar="show = false; setTimeout(() => $el.remove(), 200);"
    x-on:keyup.escape.window="$dispatch('close-sidebar')"
    x-transition:enter="fadeIn duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100 backdrop-blur"
    x-transition:leave="fadeOut duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
>
    <div class="absolute -z-1 top-0 bottom-0 left-0 right-0 bg-black/50 backdrop-blur" @click="$dispatch('close-sidebar')"></div>

    <aside
        class="fixed top-0 right-0 h-screen w-full sm:w-1/3 bg-white dark:bg-gray-800 shadow-lg z-50 flex flex-col"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
    >
        <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $title }}</h2>
            <button @click="$dispatch('close-sidebar')" class="cursor-pointer text-gray-500 hover:text-gray-800 dark:hover:text-gray-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto p-4">
            {!! $slot !!}
        </div>
    </aside>
</div>
