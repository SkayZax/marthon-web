@extends("layout.app")

@section('title', '404 - Page introuvable')

@section('contenu')

<div class="error-container">
    <div class="error-content">
        <div class="error-code-wrapper">
            <div class="error-code" data-code="4">4</div>
            <div class="error-code" data-code="0">0</div>
            <div class="error-code" data-code="4">4</div>
        </div>
        <div class="error-message-wrapper">
            <h1 class="error-title">Page introuvable</h1>
            <p class="error-description">La page que vous recherchez semble avoir disparu dans les méandres du web.</p>
        </div>
        <div class="error-actions">
            <a href="{{ route('accueil') }}" class="btn-home">
                <span>Retour à l'accueil</span>
            </a>
        </div>
        <div class="error-decoration">
            <div class="decoration-spike decoration-spike-1"></div>
            <div class="decoration-spike decoration-spike-2"></div>
            <div class="decoration-spike decoration-spike-3"></div>
            <div class="decoration-spike decoration-spike-4"></div>
        </div>
    </div>
</div>

@endsection

<style>
@font-face {
    font-family: 'Zaza';
    src: url('{{ asset("fonts/ZazaZipGongh-Regular.ttf") }}') format('truetype');
    font-weight: normal;
    font-style: normal;
}

:root {
    --black: #000000;
    --red: #7f1d1d;
    --white: #f0EDE8;
}

.error-container {
    min-height: calc(100vh - 120px);
    background: var(--black);
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 4rem 2rem;
}

.error-container::before {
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

.error-container::after {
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

.error-content {
    position: relative;
    z-index: 1;
    text-align: center;
    max-width: 900px;
    width: 100%;
}

.error-code-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2rem;
    perspective: 1000px;
}

.error-code {
    font-family: 'Zaza', sans-serif;
    font-size: clamp(4rem, 15vw, 12rem);
    font-weight: normal;
    color: var(--red);
    text-shadow: 
        0 0 20px rgba(127, 29, 29, 0.5),
        0 0 40px rgba(127, 29, 29, 0.3),
        0 4px 8px rgba(0, 0, 0, 0.8);
    animation: float 3s ease-in-out infinite;
    transform-style: preserve-3d;
    position: relative;
    display: inline-block;
}

.error-code[data-code="4"]:nth-of-type(1) {
    animation-delay: 0s;
}

.error-code[data-code="0"] {
    animation-delay: 0.5s;
    animation-name: float, pulse;
    animation-duration: 3s, 2s;
    animation-iteration-count: infinite, infinite;
}

.error-code[data-code="4"]:nth-of-type(2) {
    animation-delay: 1s;
}

@keyframes float {
    0%, 100% {
        transform: translateY(0) rotateY(0deg);
    }
    50% {
        transform: translateY(-20px) rotateY(5deg);
    }
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
}

.error-message-wrapper {
    margin-bottom: 3rem;
    animation: fadeInUp 0.8s ease 0.3s both;
}

.error-title {
    font-family: 'Zaza', sans-serif;
    font-size: clamp(2rem, 5vw, 3.5rem);
    color: var(--white);
    margin: 0 0 1rem 0;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.8);
    letter-spacing: 2px;
}

.error-description {
    font-family: 'Roboto', sans-serif;
    font-size: clamp(1rem, 2vw, 1.25rem);
    color: rgba(240, 237, 232, 0.8);
    margin: 0;
    line-height: 1.6;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.error-actions {
    animation: fadeInUp 0.8s ease 0.6s both;
}

.btn-home {
    display: inline-block;
    background-color: var(--red);
    color: var(--white);
    padding: 1rem 2.5rem;
    border-radius: 0;
    text-decoration: none;
    font-family: 'Roboto', sans-serif;
    font-weight: 700;
    font-size: 1.1rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 
        0 8px 32px rgba(127, 29, 29, 0.4),
        0 0 0 1px rgba(255, 255, 255, 0.1);
    border: 2px solid var(--red);
    position: relative;
    overflow: hidden;
    clip-path: polygon(
        0% 0%, 
        98% 0%, 
        100% 3%, 
        100% 97%, 
        98% 100%, 
        2% 100%, 
        0% 97%, 
        0% 3%
    );
}

.btn-home::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.btn-home:hover::before {
    left: 100%;
}

.btn-home:hover {
    transform: translateY(-4px) scale(1.05);
    box-shadow: 
        0 16px 48px rgba(127, 29, 29, 0.6),
        0 0 0 1px rgba(255, 255, 255, 0.2);
    background-color: #9a2a2a;
}

.btn-home:active {
    transform: translateY(-2px) scale(1.02);
}

.error-decoration {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    pointer-events: none;
    z-index: 0;
}

.decoration-spike {
    position: absolute;
    background-color: var(--red);
    width: 40px;
    height: 40px;
    clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
    opacity: 0.3;
    animation: spikeFloat 4s ease-in-out infinite;
}

.decoration-spike-1 {
    top: 10%;
    left: 10%;
    animation-delay: 0s;
}

.decoration-spike-2 {
    top: 20%;
    right: 15%;
    animation-delay: 1s;
    transform: rotate(45deg);
}

.decoration-spike-3 {
    bottom: 15%;
    left: 20%;
    animation-delay: 2s;
    transform: rotate(-45deg);
}

.decoration-spike-4 {
    bottom: 10%;
    right: 10%;
    animation-delay: 1.5s;
    transform: rotate(90deg);
}

@keyframes spikeFloat {
    0%, 100% {
        transform: translateY(0) translateX(0) rotate(var(--rotation, 0deg));
        opacity: 0.3;
    }
    50% {
        transform: translateY(-30px) translateX(20px) rotate(var(--rotation, 0deg));
        opacity: 0.6;
    }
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

@media (max-width: 768px) {
    .error-code-wrapper {
        gap: 0.5rem;
    }
    
    .error-code {
        font-size: clamp(3rem, 20vw, 8rem);
    }
    
    .btn-home {
        padding: 0.875rem 2rem;
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .error-container {
        padding: 2rem 1rem;
    }
    
    .error-code-wrapper {
        gap: 0.25rem;
    }
    
    .decoration-spike {
        width: 30px;
        height: 30px;
    }
}
</style>
