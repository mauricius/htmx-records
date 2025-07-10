<button
    @click="$refs.player.currentTime = $refs.player.currentTime + 10;"
    aria-label="Skip 10 seconds"
    class="cursor-pointer hover:text-pink-700 dark:text-gray-400"
    title="Skip 10 seconds"
    type="button"
>
    <svg width="24" height="24" fill="none">
        <path
            d="M17.509 16.95c-2.862 2.733-7.501 2.733-10.363 0-2.861-2.734-2.861-7.166 0-9.9 2.862-2.733 7.501-2.733 10.363 0 .38.365.711.759.991 1.176"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        <path d="M19 5v3.111c0 .491-.398.889-.889.889H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round" />
    </svg>
</button>
