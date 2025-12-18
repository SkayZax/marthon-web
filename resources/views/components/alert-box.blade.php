@props([
    'type' => 'success'
])

@php
    $styles = match($type) {
        'success' => [
            'border' => 'border-green-500',
            'text' => 'text-green-400',
        ],
        'warning' => [
            'border' => 'border-yellow-500',
            'text' => 'text-yellow-400',
        ],
        'error' => [
            'border' => 'border-red-600',
            'text' => 'text-red-500',
        ],
        default => [
            'border' => 'border-gray-500',
            'text' => 'text-gray-300',
        ],
    };
@endphp

    <span {{ $attributes->merge([
        'class' => '
            article-grunge
            ' . $styles['border'] . '
            ' . $styles['text']
    ]) }}>
        {{ $slot }}
    </span>

<style>
    /* PAGE */


    /* ARTICLE */
    .article-grunge {
        position: relative;
        max-width: 520px;      /* ⬅ plus petit */
        width: 100%;
        padding: 1.4rem 1.2rem; /* ⬅ padding réduit */
        background: #111;
        border: 2px solid;
        border-radius: 10px 3px 9px 4px;
        font-size: 0.85rem;     /* ⬅ texte plus compact */
        font-weight: 600;
        letter-spacing: 0.05em; /* ⬅ moins espacé */
        text-transform: uppercase;
        box-shadow:
                0 0 0 1px rgba(255,255,255,0.04),
                0 12px 30px rgba(0,0,0,0.8);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    /* GRAIN */
    .article-grunge::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image:
                repeating-linear-gradient(
                        0deg,
                        rgba(255,255,255,0.025) 0px,
                        rgba(255,255,255,0.025) 1px,
                        transparent 1px,
                        transparent 3px
                );
        pointer-events: none;
        mix-blend-mode: overlay;
    }

    /* DÉTAIL SALE (plus discret) */
    .article-grunge::after {
        content: "";
        position: absolute;
        bottom: -4px;
        left: 20%;
        width: 60%;
        height: 4px;
        background: rgba(255,255,255,0.06);
        filter: blur(4px);
    }

    /* HOVER (plus soft) */
    .article-grunge:hover {
        transform: rotate(-0.25deg) scale(1.01);
        box-shadow:
                0 0 0 1px rgba(255,255,255,0.05),
                0 20px 45px rgba(0,0,0,0.9);
    }
</style>