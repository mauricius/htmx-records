@props(['as' => 'h1'])

<{{ $as }} {{ $attributes->merge(['class' => 'font-bold text-3xl text-black dark:text-gray-300 tracking-tight mb-12']) }}>
    {{ $slot }}
</{{ $as }}>
