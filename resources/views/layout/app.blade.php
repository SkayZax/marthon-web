<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ isset($title) ? $title : "Page en cours" }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header>Ma super application</header>
<nav>
    <x-bouton onclick="window.location='{{ route('accueil') }}'">
        Accueil
    </x-bouton>

    <x-bouton onclick="window.location='{{ route('contact') }}'">
        Contact
    </x-bouton>

    <x-bouton onclick="window.location='{{ route('apropos') }}'">
        À propos
    </x-bouton>

    @auth
        {{ Auth::user()->name }}

        <x-bouton
                onclick="document.getElementById('logout').submit(); return false;"
        >
            Logout
        </x-bouton>
        <form id="logout" action="{{ route('logout') }}" method="post" style="display:none;">
            @csrf
        </form>
    @else
        <x-bouton onclick="window.location='{{ route('login') }}'">
            Login
        </x-bouton>

        <x-bouton onclick="window.location='{{ route('register') }}'">
            Register
        </x-bouton>
    @endauth
</nav>

<main>
    <!-- ALERT -->
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <x-alert-box type="error">
                {{ $error }}
            </x-alert-box><br>
        @endforeach
    @endif

    @yield("contenu")
</main>

<footer>IUT de Lens</footer>
</body>
</html>