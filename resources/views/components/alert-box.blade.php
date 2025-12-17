@props([
    'type' => 'success'
])

@php
    $classes = match($type) {
        'success' => 'text-green-700',
        'warning' => 'text-yellow-700',
        'error'   => 'text-red-600',
        default   => 'text-gray-700',
    };
@endphp

<span {{ $attributes->merge(['class' => 'text-sm ' . $classes]) }}>
    {{ $slot }}
</span>