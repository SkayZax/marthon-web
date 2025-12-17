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
                <span class="user-name">
                    {{ Auth::user()->name }}
                </span>

                <x-bouton
                    class="logout-btn"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                >
                    Logout
                </x-bouton>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                    @csrf
                </form>
            @else
                <x-bouton
                    onclick="window.location='{{ route('register') }}'"
                    class="register-btn"
                >
                    S'inscrire
                </x-bouton>
            @endauth

        </div>
    </div>
</header>

<style>
    /* HEADER */



.site-header {
    background-color: #f0EDE8;
    border-bottom: 1px solid #f0EDE8;
    padding: 30px 0;
    font-family: 'Arial', sans-serif;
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
    color: #161616;
}

.main-nav button:hover {
    color: #a20301;
}

/* PARTIE DROITE */
.header-right {
    margin-left: auto;
    display: flex;
    align-items: center;
    gap: 20px;
}

/* USER */
.user-name {
    font-size: 0.9rem;
    font-weight: 500;
}

/* ICON BUTTON */
.icon-btn {
    background: none;
    border: none;
    padding: 0;
    cursor: pointer;
}

.icon-btn svg {
    width: 24px;
    height: 24px;
    fill: #161616;
    transition: opacity 0.3s;
}

.icon-btn:hover svg {
    opacity: 0.6;
}

/* REGISTER */
.register-btn {
    background-color: transparent;
    border: 1px solid #161616;
    padding: 8px 20px;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    cursor: pointer;
    transition: all 0.3s;
    color: #161616;
}

.register-btn:hover {
    background-color: #a20301;
    color: #f0EDE8;
    border-color: #a20301;
}

/* LOGOUT */
.logout-btn {
    background: none;
    border: 1px solid #161616;
    padding: 8px 20px;
    cursor: pointer;
    transition: all 0.3s;
}

.logout-btn:hover {
    background-color: #161616;
    color: #f0EDE8;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .header-container {
        flex-direction: column;
        gap: 20px;
    }

    .main-nav {
        position: static;
        transform: none;
    }

    .main-nav ul {
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
    }
}
</style>