@extends("layout.app")

@section('title', 'Se connecter')

@section('contenu')
<style>
@font-face {
    font-family: 'Zaza';
    src: url('{{ asset("fonts/ZazaZipGongh-Regular.ttf") }}') format('truetype');
    font-weight: normal;
    font-style: normal;
}

.login-wrapper {
    background: #000000;
    min-height: 100vh;
    padding: 4rem 0;
    position: relative;
    overflow: visible;
}

.login-wrapper::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: url('{{ asset("images/Grunge Overlay 32.jpg") }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0.7;
    mix-blend-mode: screen;
    pointer-events: none;
    z-index: 0;
}

.login-wrapper::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(255,255,255,0.03) 2px, rgba(255,255,255,0.03) 4px),
        repeating-linear-gradient(90deg, transparent, transparent 2px, rgba(255,255,255,0.03) 2px, rgba(255,255,255,0.03) 4px);
    pointer-events: none;
    opacity: 0.4;
    z-index: 0;
}

.login-container {
    max-width: 600px;
    margin: 0 auto;
    padding: 0 1.5rem;
    position: relative;
    z-index: 1;
}

.login-header {
    margin-bottom: 3rem;
    position: relative;
    text-align: left;
    animation: fadeInDown 0.8s ease;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.login-title {
    color: #ffffff;
    font-size: 4rem;
    font-weight: 900;
    font-family: 'Zaza', sans-serif;
    text-transform: uppercase;
    letter-spacing: 6px;
    margin: 0;
    line-height: 1;
    text-shadow: 2px 2px 0px #7f1d1d;
    position: relative;
    display: inline-block;
}

.login-divider {
    width: 150px;
    height: 3px;
    background: #7f1d1d;
    margin-top: 1rem;
    box-shadow: 0 0 10px rgba(127, 29, 29, 0.8);
}

.login-form-card {
    background-color: #0b0b0b;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.05);
    padding: 3rem 2.5rem;
    position: relative;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 8px 32px rgba(0,0,0,0.4);
    overflow: hidden;
    animation: fadeInUp 1s ease 0.2s both;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.login-form-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #7f1d1d, transparent);
    opacity: 0.5;
    z-index: 2;
}

.login-form-card:hover {
    box-shadow: 0 16px 48px rgba(127, 29, 29, 0.2);
    border-color: rgba(255,255,255,0.08);
}

.login-form-card:hover::before {
    opacity: 1;
}

.form-group {
    margin-bottom: 2rem;
    position: relative;
}

.form-group label {
    display: block;
    color: rgba(255,255,255,0.9);
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 0.75rem;
    font-family: 'Roboto', sans-serif;
}

.form-group input[type="email"],
.form-group input[type="password"] {
    width: 100%;
    padding: 1rem 1.25rem;
    background-color: #000000;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 8px;
    color: #ffffff;
    font-size: 1rem;
    font-family: 'Roboto', sans-serif;
    transition: all 0.3s ease;
    box-sizing: border-box;
}

.form-group input::placeholder {
    color: rgba(255,255,255,0.4);
}

.form-group input:focus {
    outline: none;
    border-color: #7f1d1d;
    box-shadow: 0 0 0 3px rgba(127, 29, 29, 0.2), 0 0 20px rgba(127, 29, 29, 0.3);
    background-color: #0a0a0a;
}

.form-group input:hover {
    border-color: rgba(255,255,255,0.15);
}

.form-checkbox-group {
    display: flex;
    align-items: center;
    margin-bottom: 2rem;
    gap: 0.75rem;
}

.form-checkbox-group input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #7f1d1d;
}

.form-checkbox-group label {
    color: rgba(255,255,255,0.8);
    font-size: 0.9rem;
    font-family: 'Roboto', sans-serif;
    cursor: pointer;
    margin: 0;
    text-transform: none;
    letter-spacing: 0;
    font-weight: 400;
}

.form-errors {
    margin-bottom: 1.5rem;
    padding: 1rem;
    background-color: rgba(127, 29, 29, 0.1);
    border-left: 3px solid #7f1d1d;
    border-radius: 4px;
}

.form-errors ul {
    margin: 0;
    padding-left: 1.5rem;
    list-style: none;
}

.form-errors li {
    color: #ff6b6b;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
    font-family: 'Roboto', sans-serif;
}

.form-errors li::before {
    content: '→';
    color: #7f1d1d;
    margin-right: 0.5rem;
    font-weight: bold;
}

.login-button-wrapper {
    margin-top: 2.5rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.login-button-wrapper .bouton,
.login-button-wrapper button {
    width: 100%;
    padding: 1rem 2rem;
    font-size: 1rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    background-color: #7f1d1d !important;
    color: #ffffff !important;
    border: 1px solid #7f1d1d !important;
    border-radius: 8px !important;
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(127, 29, 29, 0.3);
}

.login-button-wrapper .bouton:hover,
.login-button-wrapper button:hover {
    background-color: #9b2525 !important;
    border-color: #9b2525 !important;
    box-shadow: 0 6px 24px rgba(127, 29, 29, 0.5);
    transform: translateY(-2px);
}

.login-button-wrapper .bouton:focus,
.login-button-wrapper button:focus {
    outline: none !important;
    ring: none !important;
    box-shadow: 0 0 0 3px rgba(127, 29, 29, 0.3), 0 6px 24px rgba(127, 29, 29, 0.5) !important;
}

.login-link {
    text-align: center;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid rgba(255,255,255,0.1);
}

.login-link p {
    color: rgba(255,255,255,0.7);
    font-size: 0.95rem;
    font-family: 'Roboto', sans-serif;
    margin: 0;
}

.login-link a {
    color: #7f1d1d;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border-bottom: 1px solid transparent;
}

.login-link a:hover {
    color: #ffffff;
    border-bottom-color: #7f1d1d;
}

@media (max-width: 768px) {
    .login-title {
        font-size: 2.5rem;
        letter-spacing: 4px;
    }
    
    .login-form-card {
        padding: 2rem 1.5rem;
    }
}
</style>

<div class="login-wrapper">
    <div class="login-container">
        <div class="login-header">
            <h1 class="login-title">SE CONNECTER</h1>
            <div class="login-divider"></div>
        </div>

        <div class="login-form-card">
            <form action="{{ route('login') }}" method="post">
                @csrf

                @if ($errors->any())
                    <div class="form-errors">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group">
                    <label for="email">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        required 
                        placeholder="votre@email.com"
                        autocomplete="email"
                    />
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required 
                        placeholder="••••••••"
                        autocomplete="current-password"
                    />
                </div>

                <div class="form-checkbox-group">
                    <input 
                        type="checkbox" 
                        id="remember" 
                        name="remember"
                    />
                    <label for="remember">Se souvenir de moi</label>
                </div>

                <div class="login-button-wrapper">
                    <x-bouton type="submit" variant="primary">
                        Se connecter
                    </x-bouton>
                </div>
            </form>

            <div class="login-link">
                <p>Pas encore de compte ? <a href="{{ route('register') }}">Inscrivez-vous</a></p>
            </div>
        </div>
    </div>
</div>

@endsection
