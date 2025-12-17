<header class="site-header">
    <div class="header-container">

        {{-- Logo --}}
        <div class="logo">
            <img src="{{ asset('images/LARSEN_LOGO.png') }}" alt="Logo">
        </div>

        {{-- Navigation centrale --}}
        <nav class="main-nav">
            <ul>
                <li>
                    <x-bouton onclick="window.location='{{ route('accueil') }}'">
                        Accueil
                    </x-bouton>
                </li>
                <li>
                    <x-bouton onclick="window.location='{{ route('accueil') }}'">
                        Articles
                    </x-bouton>
                </li>
                <li>
                    <x-bouton onclick="window.location='{{ route('contact') }}'">
                        Contact
                    </x-bouton>
                </li>
                <li>
                    <x-bouton onclick="window.location='{{ route('apropos') }}'">
                        À propos
                    </x-bouton>
                </li>
            </ul>
        </nav>

        {{-- Partie droite --}}
        <div class="header-right">

    @auth
        <x-bouton onclick="window.location='{{ route('articles.create') }}'">
            Créer un article
        </x-bouton>

        <span>{{ Auth::user()->name }}</span>


            @endauth

            @auth
                <x-bouton onclick="window.location='{{ route('articles.create') }}'">
                    Créer un article
                </x-bouton>

                <span class="user-name" onclick="window.location='{{ route('profile.show') }}'">
                    {{ Auth::user()->name }}
                </span>

                <x-bouton
                        class="logout-btn"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                >
                    Déconnexion
                </x-bouton>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                    @csrf
                </form>
            @else
                <x-bouton onclick="window.location='{{ route('login') }}'" class="register-btn">
                    Me connecter
                </x-bouton>
                <x-bouton onclick="window.location='{{ route('register') }}'" class="register-btn">
                    S'inscrire
                </x-bouton>
            @endauth
        </div>
    </div>
</header>

<style>

:root {
    --black: #161616;
    --red: #a20301;
    --white: #ffffff;
} 

    /* HEADER */
.site-header {
    background-color: var(--black);
    border-bottom: 1px solid var(--white);
    padding: 30px 0;
    font-family: 'Roboto', sans-serif;
} 

/* CONTAINER */
.header-container {
    max-width: 100%;
    padding: 0 40px;
    display: flex;
    align-items: center;
    position: relative;
}

/* LOGO */
.logo {
    height: 80px;
    flex-shrink: 0;
}

.logo img {
    height: 100%;
    width: auto;
}

/* NAV CENTRÉE */
.main-nav {
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
}

.main-nav ul {
    list-style: none;
    display: flex;
    gap: 40px;
}

/* x-bouton => button */
.main-nav button {
    background: none;
    border: none;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    cursor: pointer;
    color: var(--white);
} 

.main-nav button:hover {
    color: var(--red);
}

/* PARTIE DROITE */
.header-right {
    margin-left: auto;
    fill: var(--white);
    align-items: center;
    gap: 20px;
} 

/* USER */
.user-name {
    border: 1px solid var(--white);
    font-size: 0.9rem;
    font-weight: 500;
    color: white;
    cursor: pointer;
} 

/* ICON BUTTON */
.icon-btn {
    background-color: var(--red);
    color: var(--white);
    border: 1px solid var(--red);
    padding: 8px 12px;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border-radius: 4px;
}

.register-btn {
    background-color: var(--white);
    color: var(--black);
    border-color: var(--red);
    cursor: pointer;
}

.register-btn:hover {
    background-color: var(--red);
    color: var(--white);
    border-color: var(--red);
}

/* LOGOUT */
.logout-btn {
    background: none;
    border: 1px solid var(--black);
    padding: 8px 20px;
    cursor: pointer;
    transition: all 0.3s;
}

.logout-btn:hover {
    background-color: var(--black);
    color: var(--white);
}

</style>