@props([
    'type' => 'button',      // type HTML : button, submit, reset
    'variant' => 'primary',  // style logique : primary, secondary
    'route' => null          // route optionnelle pour redirection
])

<button
        type="{{ $type }}"
        {{ $attributes }}
        @if($route)
            onclick="window.location='{{ route($route) }}'"
        @endif
        data-variant="{{ $variant }}"
>
    {{ $slot }}
</button>