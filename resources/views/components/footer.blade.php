<footer class="site-footer">
    <div class="footer-container">

        <div class="footer-content">

            {{-- Colonne 1 : Logo / description --}}
            <div class="footer-section">
                <a href="{{ route('accueil') }}" class="logo">
                    <img src="{{ asset('images/LOGO_NOIR.png') }}" alt="Logo">
                </a>
                <p>
                    Projet étudiant — marathon du web.<br>
                </p>
            </div>

            {{-- Colonne 2 : Navigation --}}
            <div class="footer-section">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="{{ route('accueil') }}">Accueil</a></li>
                    <li><a href="{{ route('articles.index') }}">Articles</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="{{ route('apropos') }}">À propos</a></li>
                </ul>
            </div>

            {{-- Colonne 3 : Compte --}}
            <div class="footer-section">
                <h3>Compte</h3>
                <ul>
                    @auth
                        <li><a href="{{ route('profile.show') }}">Profil</a></li>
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
                    <a href="#" class="social-link" title="X (Twitter)">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="24"
                             height="24"
                             viewBox="0 0 24 24">
                            <path d="M18.901 1.153h3.68l-8.04 9.188L24 22.846h-7.406l-5.8-7.584-6.64 7.584H.47l8.6-9.83L0 1.154h7.594l5.243 6.932 6.064-6.933zm-1.29 19.497h2.039L6.486 3.227H4.298L17.61 20.65z"/>
                        </svg>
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
    body {
        background-image: url('{{ asset("images/Grunge Overlay 32.jpg") }}');
    }
    :root {
    --black: #161616;
    --red: #7f1d1d;
    --white: #ffffff;
} 
    .site-footer {
    font-family: 'Roboto', sans-serif;
    background-color: #7f1d1d;
    border-top: 1px solid rgba(255,255,255,0.1);
    padding: 25px 0;
    position: relative;
    overflow: visible;
    z-index: 1;
    margin-top: 8rem;
}

.site-footer::before {
    content: '';
    position: absolute;
    top: -120px;
    left: 0;
    width: 100%;
    height: 120px;
    background-color: #7f1d1d;
    clip-path: polygon(
        0% 100%, 1% 98%, 2% 100%, 3% 95%, 4% 100%, 5% 92%, 6% 98%, 7% 88%, 8% 100%, 9% 85%,
        10% 96%, 11% 82%, 12% 100%, 13% 78%, 14% 94%, 15% 75%, 16% 100%, 17% 88%, 18% 96%, 19% 70%,
        20% 100%, 21% 85%, 22% 98%, 23% 65%, 24% 100%, 25% 80%, 26% 95%, 27% 60%, 28% 100%, 29% 90%,
        30% 100%, 31% 72%, 32% 98%, 33% 55%, 34% 100%, 35% 85%, 36% 96%, 37% 50%, 38% 100%, 39% 88%,
        40% 100%, 41% 68%, 42% 94%, 43% 45%, 44% 100%, 45% 82%, 46% 98%, 47% 40%, 48% 100%, 49% 90%,
        50% 100%, 51% 65%, 52% 96%, 53% 35%, 54% 100%, 55% 85%, 56% 95%, 57% 30%, 58% 100%, 59% 88%,
        60% 100%, 61% 58%, 62% 94%, 63% 25%, 64% 100%, 65% 80%, 66% 98%, 67% 20%, 68% 100%, 69% 92%,
        70% 100%, 71% 52%, 72% 96%, 73% 15%, 74% 100%, 75% 85%, 76% 95%, 77% 10%, 78% 100%, 79% 88%,
        80% 100%, 81% 45%, 82% 94%, 83% 5%, 84% 100%, 85% 82%, 86% 98%, 87% 0%, 88% 100%, 89% 90%,
        90% 100%, 91% 38%, 92% 96%, 93% 0%, 94% 100%, 95% 85%, 96% 95%, 97% 0%, 98% 100%, 99% 88%, 100% 100%
    );
    z-index: 0;
    pointer-events: none;
}

.site-footer::after {
    content: '';
    position: absolute;
    top: -80px;
    left: 0;
    width: 100%;
    height: 80px;
    background-color: #7f1d1d;
    clip-path: polygon(
        0% 100%, 3% 95%, 6% 100%, 9% 88%, 12% 98%, 15% 82%, 18% 100%, 21% 75%, 24% 96%, 27% 68%,
        30% 100%, 33% 85%, 36% 94%, 39% 60%, 42% 100%, 45% 80%, 48% 98%, 51% 50%, 54% 100%, 57% 88%,
        60% 100%, 63% 65%, 66% 96%, 69% 40%, 72% 100%, 75% 82%, 78% 95%, 81% 30%, 84% 100%, 87% 85%,
        90% 100%, 93% 55%, 96% 94%, 99% 20%, 100% 100%
    );
    opacity: 0.85;
    z-index: 0;
    pointer-events: none;
}

.footer-container {
    position: relative;
    z-index: 2;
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
    gap: 20px;
}

.footer-section {
    flex: 1;
    min-width: 200px;
}

.footer-section .logo {
    height: 45px;
    margin-bottom: 10px;
    display: block;
    text-decoration: none;
    cursor: pointer;
}

.footer-section .logo img {
    height: 100%;
    width: auto;
    transition: opacity 0.3s ease;
}

.footer-section .logo:hover img {
    opacity: 0.8;
}

.footer-section h3 {
    color: #ffffff;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 10px;
} 

.footer-section p,
.footer-section a {
    color: var(--white);
    text-decoration: none;
    font-size: 0.8rem;
    line-height: 1.5;
} 

.footer-section a:hover {
    opacity: 1;
    color: #ffffff;
    text-decoration: underline;
} 

.footer-section ul {
    list-style: none;
}

.footer-section ul li {
    margin-bottom: 5px;
}

.social-links {
    display: flex;
    gap: 12px;
    margin-top: 10px;
}

.social-link {
    width: 32px;
    height: 32px;
    border: 1px solid rgba(255,255,255,0.3);
    color: var(--white);
    background-color: rgba(255,255,255,0.1);
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    border-radius: 2px;
} 

.social-link:hover {
    background-color: rgba(255,255,255,0.2);
    border-color: rgba(255,255,255,0.5);
    color: var(--white);
} 

.social-link svg {
    fill: #ffffff;
}

.social-link:hover svg {
    fill: #ffffff;
} 

.social-icon {
    width: 18px;
    height: 18px;
    fill: currentColor;
}

.footer-bottom {
    margin-top: 20px;
    padding-top: 15px;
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