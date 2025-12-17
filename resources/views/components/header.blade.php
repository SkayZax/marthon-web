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
        <x-bouton onclick="window.location='{{ route('articles.create') }}'">
            Créer un article
        </x-bouton>

        <span>{{ Auth::user()->name }}</span>

        <x-bouton
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
        >
            Logout
        </x-bouton>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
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
