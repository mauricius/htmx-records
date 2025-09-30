@props(['href', 'name', 'image'])

<li>
    <a href="{{ $href }}"
        class="flex items-center px-4 py-2 hover:bg-pink-50 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-800 dark:text-gray-200"
        title="{{ $name }}">
        <img src="{{ $image }}" alt="{{ $name }}" class="w-10 h-10 rounded object-cover mr-3" />
        <span>{{ $name }}</span>
    </a>
</li>
