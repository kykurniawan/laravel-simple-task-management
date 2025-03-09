@props([
    'theme' => 'gray',
])
@php
    $themeClass = match ($theme) {
        'gray' => 'bg-gray-100 text-gray-600 hover:bg-gray-200',
        'sky' => 'bg-sky-200 text-sky-700 hover:bg-sky-300',
        'red' => 'bg-red-200 text-red-700 hover:bg-red-300',
        default => 'bg-gray-100 text-gray-600 hover:bg-gray-200',
    };
@endphp
<button {{ $attributes->merge(['class' => 'cursor-pointer px-4 py-2 rounded uppercase text-xs font-medium ' . $themeClass]) }}>
    {{ $slot }}
</button>
