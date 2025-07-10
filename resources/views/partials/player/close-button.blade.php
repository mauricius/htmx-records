<button
    type="button"
    class="rounded-lg cursor-pointer hover:text-pink-500 text-xs leading-6 font-semibold text-gray-500 dark:text-slate-100 dark:ring-0"
    @click="if (confirm('Do you really want to close the player?')) {
        $refs.player.pause();
        playing = false;
        htmx.ajax('DELETE', '{{ route('player.close') }}', { target: '#audio-player', swap: 'innerHTML' })
    }"
    title="Close player"
    aria-label="Close player"
>
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
        stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
    </svg>
</button>
