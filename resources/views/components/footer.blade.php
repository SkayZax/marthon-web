<footer class="site-footer">
    <div class="footer-container">

        <div class="footer-content">

            {{-- Colonne 1 : Logo / description --}}
            <div class="footer-section">
                <div class="logo">
                    <img src="{{ asset('images/LARSEN_LOGO.png') }}" alt="Logo">
                </div>
                <p>
                    Projet étudiant — marathon du web.<br>
                </p>
            </div>

            {{-- Colonne 2 : Navigation --}}
            <div class="footer-section">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="{{ route('accueil') }}">Accueil</a></li>
                    <li><a href="{{ route('accueil') }}">Article</a></li>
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M20.947 8.305a6.53 6.53 0 0 0-.419-2.216 4.61 4.61 0 0 0-2.633-2.633 6.606 6.606 0 0 0-2.186-.42c-.962-.043-1.267-.055-3.709-.055s-2.755 0-3.71.055a6.606 6.606 0 0 0-2.185.42 4.607 4.607 0 0 0-2.633 2.633 6.554 6.554 0 0 0-.419 2.185c-.043.963-.056 1.268-.056 3.71s0 2.754.056 3.71c.015.748.156 1.486.419 2.187a4.61 4.61 0 0 0 2.634 2.632 6.584 6.584 0 0 0 2.185.45c.963.043 1.268.056 3.71.056s2.755 0 3.71-.056a6.59 6.59 0 0 0 2.186-.419 4.615 4.615 0 0 0 2.633-2.633c.263-.7.404-1.438.419-2.187.043-.962.056-1.267.056-3.71-.002-2.442-.002-2.752-.058-3.709zm-8.953 8.297c-2.554 0-4.623-2.069-4.623-4.623s2.069-4.623 4.623-4.623a4.623 4.623 0 0 1 0 9.246zm4.807-8.339a1.077 1.077 0 0 1-1.078-1.078 1.077 1.077 0 1 1 2.155 0c0 .596-.482 1.078-1.077 1.078z"></path><circle cx="11.994" cy="11.979" r="3.003"></circle></svg>
                    </a>

                    <a href="#" class="social-link" title="YouTube">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M21.593 7.203a2.506 2.506 0 0 0-1.762-1.766C18.265 5.007 12 5 12 5s-6.264-.007-7.831.404a2.56 2.56 0 0 0-1.766 1.778c-.413 1.566-.417 4.814-.417 4.814s-.004 3.264.406 4.814c.23.857.905 1.534 1.763 1.765 1.582.43 7.83.437 7.83.437s6.265.007 7.831-.403a2.515 2.515 0 0 0 1.767-1.763c.414-1.565.417-4.812.417-4.812s.02-3.265-.407-4.831zM9.996 15.005l.005-6 5.207 3.005-5.212 2.995z"></path></svg>
                    </a>
                </div>
            </div>

        </div>

        {{-- Bas de footer --}}
        <div class="footer-bottom">
            <p>© {{ date('Y') }} — Tous droits réservés</p>
        </div>

    </div>
</footer>

<style>
    :root {
    --black: #161616;
    --red: #a20301;
    --white: #ffffff;
} 
    .site-footer {
    font-family: 'Roboto', sans-serif;
    background-color: var(--black);
    border-top: 1px solid var(--white);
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
    color: var(--white);
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 15px;
} 

.footer-section p,
.footer-section a {
    color: var(--white);
    text-decoration: none;
    font-size: 0.85rem;
    line-height: 1.6;
} 

.footer-section a:hover {
    opacity: 1;
    color: var(--red);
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
    border: 1px solid var(--white);
    color: var(--white);
    background-color: var(--white);
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    border-radius: 2px;
} 

.social-link:hover {
    background-color: var(--red);
    border-color: var(--red);
    color: var(--white);
} 

.social-link svg {
    fill: var(--black);
}

.social-link:hover svg {
    fill: var(--white);
} 

.social-icon {
    width: 18px;
    height: 18px;
    fill: currentColor;
}

.footer-bottom {
    margin-top: 30px;
    padding-top: 20px;
    text-align: center;
}

.footer-bottom p {
    color: var(--white);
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