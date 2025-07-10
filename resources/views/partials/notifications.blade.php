<div id="notifications">
    <style>
        #notifications ul:not(:has(li))::before {
            content: "Nothing to see here!";
        }
    </style>
    @if (count($notifications))
        <ul role="list" class="divide-y divide-gray-100 dark:divide-gray-700">
            @foreach ($notifications as $notification)
                <li id="notification_{{ $notification->id }}" class="notification flex justify-between gap-x-6 py-2">
                    <div class="flex min-w-0 gap-x-4">
                        <div class="min-w-0 flex-auto">
                            <p class="text-sm/6 font-semibold text-gray-900 dark:text-gray-400">
                            @switch($notification->type)
                                @case(\App\Notifications\Registered::class)
                                    Registered
                                    @break
                                @case(\App\Notifications\SongStarted::class)
                                    Song Started
                                    @break
                                @default
                                    Notification
                            @endswitch
                            </p>
                            <p class="mt-1 text-xs/5 text-gray-500">{{ $notification->data['message'] }}</p>
                        </div>
                    </div>
                    <div class="hidden shrink-0 sm:flex sm:flex-col sm:items-end">
                        <button
                            class="cursor-pointer rounded-md border border-transparent p-1 text-center text-sm transition-all text-gray-500 hover:bg-slate-200 focus:bg-slate-200 active:bg-slate-200 disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
                            type="button"
                            hx-delete="{{ route('notifications.delete', ['id' => $notification->id]) }}"
                            hx-target="closest li"
                            hx-swap="outerHTML swap:0.5s"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
                                <path fill-rule="evenodd"
                                    d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                        <p class="mt-1 text-xs/5 text-gray-500"><time datetime="{{ $notification->created_at->toDateTimeString() }}">{{ $notification->created_at->diffForHumans() }}</time></p>
                    </div>
                </li>
            @endforeach
        </ul>

        <hr class="my-4">

        <x-primary-button
            type="button"
            hx-delete="{{ route('notifications.clear') }}"
            hx-confirm="Are you sure you want to clear all notifications?"
            hx-target="#notifications"
            hx-swap="outerHTML"
        >
            Clear All
        </x-primary-button>
    @else
        Nothing to see here!
    @endif
</div>
