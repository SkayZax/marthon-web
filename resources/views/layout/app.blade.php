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
    <!-- ALERT -->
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
</style>