@props([
    'type' => 'button',
    'variant' => 'primary',
    'onclick' => null
])

@php
    $baseClasses = "px-4 py-2 rounded-md font-semibold transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2";

    $variantClasses = match($variant) {
        'primary' => 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500',
        'secondary' => 'bg-gray-200 text-gray-800 hover:bg-gray-300 focus:ring-gray-400',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500',
        default => 'bg-gray-100 text-gray-800 hover:bg-gray-200 focus:ring-gray-300',
    };
@endphp

<button
        type="{{ $type }}"
        class="{{ $baseClasses }} {{ $variantClasses }} {{ $attributes->get('class') }}"
        @if($onclick)
            onclick="{{ $onclick }}"
        @endif
>
    {{ $slot }}
</button>