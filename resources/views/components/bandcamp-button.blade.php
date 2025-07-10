@props(['href'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'flex items-center gap-2 px-4 py-2 rounded bg-[#629aa9] hover:bg-[#50808c] text-white font-semibold transition']) }}>
    @include('icons.bandcamp', ['class' => 'h-5 w-full'])
</a>
