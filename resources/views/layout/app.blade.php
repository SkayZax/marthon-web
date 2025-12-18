<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Page en cours') | Larsen_</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<x-header/>
<main>


    <div class="article-page">
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <x-alert-box type="error">
                {{ $error }}
            </x-alert-box><br>
        @endforeach
    @endif

    @if (session('success'))
        <x-alert-box type="success">
            {{ session('success') }}
        </x-alert-box><br>
    @endif
    </div>

    @yield("contenu")
</main>

<x-footer/>
</body>
</html>

<style>
    body{
        background-color: #191919ff;
        overflow-x: hidden;
    }
    main {
        position: relative;
        z-index: 1;
    }
    .article-page {
        display: flex;
        width: 100%;
        justify-content: center;
        align-items: center;
        background-color: transparent;
        padding: 1.5rem 0.75rem;
        position: absolute;
        z-index: 1000;
        flex-direction: column;
        gap: 10px;
    }
</style>