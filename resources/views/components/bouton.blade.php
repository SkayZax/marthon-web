@props([
    'type' => 'button',
    'variant' => 'primary',
    'onclick' => null
])

<button
        type="{{ $type }}"
        {{ $attributes }}
        @if($onclick)
            onclick="{{ $onclick }}"
        @endif
        data-variant="{{ $variant }}"
>
    {{ $slot }}
</button>