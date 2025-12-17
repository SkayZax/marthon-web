@extends("layout.app")

@section('contenu')

    <div class="error-page">
        <div class="error-code">404</div>
        <div class="error-message">La page que vous recherchez n'existe pas.</div>
        <p class="error-action"><a href="{{ route('accueil') }}" class="btn-home">Retour à l'accueil</a></p>
    </div>

@endsection

<style>
    :root {
        --bg: #161616;
        --red: #ff2d2d;
        --white: #f0EDE8; 
    }

    .error-page {
        min-height: calc(100vh - 120px);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 1rem;
        background: var(--bg);
        padding: 40px 20px;
        color: var(--red);
        text-align: center;
        font-family: 'Roboto', sans-serif;
    }

    .error-code {
        font-size: clamp(3rem, 10vw, 8rem);
        font-weight: 800;
        letter-spacing: 2px;
        color: var(--red);
        margin: 0;
        text-shadow: 0 2px 8px rgba(0,0,0,0.7);
    }

    .error-message {
        font-size: clamp(1rem, 2.5vw, 1.5rem);
        color: var(--red);
        margin: 0;
        max-width: 720px;
        opacity: 0.95;
    }

    .btn-home {
        display: inline-block;
        margin-top: 1rem;
        background-color: var(--red);
        color: var(--white);
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 700;
        transition: transform .12s ease, box-shadow .12s ease, opacity .12s ease;
        box-shadow: 0 6px 20px rgba(255,45,45,0.18);
        border: 1px solid rgba(255,255,255,0.06);
    }

    .btn-home:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 36px rgba(255,45,45,0.2);
        background-color: var(--white);
        color: var(--black);
    }

    @media (max-width: 480px) {
        .error-page { padding: 20px; }
        .error-message { font-size: 1rem; }
    }
</style>
