<label class="inline-block font-medium text-sm text-gray-700 dark:text-gray-300">Password Strength:</label>
<progress
    max="100"
    value="{{ $percent }}"
    @class([
        'inline-block h-2 rounded bg-white',
        '[&::-webkit-progress-value]:bg-red-500 [&::-moz-progress-bar]:bg-red-500' => $percent <= 25,
        '[&::-webkit-progress-value]:bg-orange-500 [&::-moz-progress-bar]:bg-orange-500' => $percent > 25 && $percent <= 50,
        '[&::-webkit-progress-value]:bg-yellow-500 [&::-moz-progress-bar]:bg-yellow-500' => $percent > 50 && $percent <= 75,
        '[&::-webkit-progress-value]:bg-green-500 [&::-moz-progress-bar]:bg-green-500' => $percent > 75,
    ])
>
    {{ $percent }}%
</progress>
<span class="inline-block text-sm text-gray-700 dark:text-gray-300">({{ $level }})</span>
@foreach ($suggestions as $suggestion)
    <p class="tfont-medium text-sm text-gray-700 dark:text-gray-300 mt-1">- {{ $suggestion }}</p>
@endforeach
