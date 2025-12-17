<header>Ma super application</header>

<nav>
    <a href="{{ route('accueil') }}">Accueil</a>
    <a href="{{ route('contact') }}">Contact</a>
    <a href="{{ route('apropos') }}">À propos</a>

    @auth
        {{ Auth::user()->name }}
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    @else
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Register</a>
    @endauth
</nav>
