<footer class="site-footer">
    <div class="footer-container">

        <div class="footer-content">

            {{-- Colonne 1 : Logo / description --}}
            <div class="footer-section">
                <div class="logo">
                    <img src="{{ asset('images/LARSEN_LOGO.png') }}" alt="Logo">
                </div>
                <p>
                    Projet étudiant — Design & développement web.<br>
                    Ma super application Laravel.
                </p>
            </div>

            {{-- Colonne 2 : Navigation --}}
            <div class="footer-section">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="{{ route('accueil') }}">Accueil</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="{{ route('apropos') }}">À propos</a></li>
                </ul>
            </div>

            {{-- Colonne 3 : Compte --}}
            <div class="footer-section">
                <h3>Compte</h3>
                <ul>
                    @auth
                        <li><a href="#">Profil</a></li>
                        <li>
                            <a href="#"
                               onclick="event.preventDefault(); document.getElementById('logout-form-footer').submit();">
                                Déconnexion
                            </a>
                        </li>

                        <form id="logout-form-footer"
                              action="{{ route('logout') }}"
                              method="POST"
                              style="display:none;">
                            @csrf
                        </form>
                    @else
                        <li><a href="{{ route('login') }}">Connexion</a></li>
                        <li><a href="{{ route('register') }}">Inscription</a></li>
                    @endauth
                </ul>
            </div>

            {{-- Colonne 4 : Réseaux --}}
            <div class="footer-section">
                <h3>Réseaux</h3>
                <div class="social-links">
                    <a href="#" class="social-link" title="Instagram">
                        <svg class="social-icon" viewBox="0 0 24 24">
                            <path d="M7 2C4.24 2 2 4.24 2 7V17C2 19.76 4.24 22 7 22H17C19.76 22 22 19.76 22 17V7C22 4.24 19.76 2 17 2H7ZM12 7C14.76 7 17 9.24 17 12C17 14.76 14.76 17 12 17C9.24 17 7 14.76 7 12C7 9.24 9.24 7 12 7Z"/>
                        </svg>
                    </a>

                    <a href="#" class="social-link" title="YouTube">
                        <svg class="social-icon" viewBox="0 0 24 24">
                            <path d="M10 15L15 12L10 9V15Z"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>

        {{-- Bas de footer --}}
        <div class="footer-bottom">
            <p>© {{ date('Y') }} Ma super application — Tous droits réservés</p>
        </div>

    </div>
</footer>

<style>
    .site-footer {
    background-color: #ffffff;
    border-top: 1px solid #e0e0e0;
    padding: 40px 0;
    margin-top: auto;
}

.footer-container {
    width: 90%;
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 15px;
}


.footer-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 30px;
}

.footer-section {
    flex: 1;
    min-width: 200px;
}

.footer-section .logo {
    height: 60px;
    margin-bottom: 15px;
}

.footer-section .logo img {
    height: 100%;
    width: auto;
}

.footer-section h3 {
    color: #000000;
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 15px;
}

.footer-section p,
.footer-section a {
    color: #000000;
    text-decoration: none;
    font-size: 0.85rem;
    line-height: 1.6;
    opacity: 0.7;
}

.footer-section a:hover {
    opacity: 1;
}

.footer-section ul {
    list-style: none;
}

.footer-section ul li {
    margin-bottom: 8px;
}

.social-links {
    display: flex;
    gap: 12px;
    margin-top: 10px;
}

.social-link {
    width: 32px;
    height: 32px;
    border: 1px solid #000000;
    color: #000000;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    border-radius: 2px;
}

.social-link:hover {
    background-color: #000000;
    color: #ffffff;
}

.social-icon {
    width: 18px;
    height: 18px;
    fill: currentColor;
}

.footer-bottom {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e0e0e0;
    text-align: center;
}

.footer-bottom p {
    color: #000000;
    font-size: 0.75rem;
    opacity: 0.5;
}

@media (max-width: 768px) {
    .footer-container {
        padding: 0 20px;
    }

    .footer-content {
        flex-direction: column;
        text-align: center;
    }
}
</style>