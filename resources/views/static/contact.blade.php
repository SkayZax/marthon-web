@extends("layout.app")

@section('title', 'Contact')

@section('contenu')
<style>
@font-face {
    font-family: 'Zaza';
    src: url('{{ asset("fonts/ZazaZipGongh-Regular.ttf") }}') format('truetype');
    font-weight: normal;
    font-style: normal;
}

.contact-container {
    background: #000000;
    padding: 3rem 0;
    position: relative;
    overflow: visible;
}

.contact-container::before {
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

.contact-container::after {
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

.contact-wrapper {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 2rem;
    position: relative;
    z-index: 2;
}

.contact-header {
    margin-bottom: 5rem;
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

.contact-title {
    color: #ffffff;
    font-size: 3.5rem;
    font-weight: 900;
    font-family: 'Zaza', sans-serif;
    text-transform: uppercase;
    letter-spacing: 5px;
    margin-bottom: 1.5rem;
    background: linear-gradient(180deg, #ffffff 0%, rgba(255,255,255,0.8) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.contact-divider {
    width: 100px;
    height: 4px;
    background: linear-gradient(90deg, #7f1d1d, transparent);
    margin: 0;
    border-radius: 2px;
    box-shadow: 0 0 20px rgba(127, 29, 29, 0.5);
}

.contact-content {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2.5rem;
    margin-bottom: 3rem;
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

@media (min-width: 1024px) {
    .contact-content {
        grid-template-columns: 1fr 1.2fr;
        gap: 2.5rem;
    }
}

.contact-info {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.contact-info-card {
    background-color: #0b0b0b;
    border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.05);
    padding: 1rem 1.25rem;
    position: relative;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 16px rgba(0,0,0,0.4);
    overflow: hidden;
}

.contact-info-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #7f1d1d, transparent);
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: 2;
}

.contact-info-card:hover {
    transform: translateY(-4px) scale(1.01);
    box-shadow: 0 8px 24px rgba(127, 29, 29, 0.2), 0 0 0 1px rgba(255,255,255,0.08);
    border-color: rgba(255,255,255,0.1);
}

.contact-info-card:hover::before {
    opacity: 1;
}

.contact-info-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.5rem;
}

.contact-info-icon {
    width: 32px;
    height: 32px;
    background: #7f1d1d;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.contact-info-icon svg {
    width: 16px;
    height: 16px;
    fill: #ffffff;
}

.contact-info-label {
    color: rgba(255,255,255,0.7);
    font-size: 0.65rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
    font-family: 'Roboto', sans-serif;
}

.contact-info-value {
    color: #ffffff;
    font-size: 0.9rem;
    font-weight: 500;
    font-family: 'Roboto', sans-serif;
    line-height: 1.5;
    margin-top: 0.25rem;
}

.contact-info-value a {
    color: #ffffff;
    text-decoration: none;
    border-bottom: 1px solid rgba(127, 29, 29, 0.5);
    transition: all 0.3s ease;
}

.contact-info-value a:hover {
    color: #7f1d1d;
    border-bottom-color: #7f1d1d;
}

.contact-map-section {
    position: relative;
}

.contact-map-title {
    color: #ffffff;
    font-size: 1.1rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 1rem;
    font-family: 'Roboto', sans-serif;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.contact-map-title svg {
    width: 20px;
    height: 20px;
    fill: #7f1d1d;
}

.contact-map-wrapper {
    background-color: #0b0b0b;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.05);
    padding: 0;
    overflow: hidden;
    position: relative;
    box-shadow: 0 8px 32px rgba(0,0,0,0.4);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.contact-map-wrapper::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #7f1d1d, transparent);
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: 2;
}

.contact-map-wrapper:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 24px 64px rgba(127, 29, 29, 0.3), 0 0 0 1px rgba(255,255,255,0.1);
    border-color: rgba(255,255,255,0.12);
}

.contact-map-wrapper:hover::before {
    opacity: 1;
}


.contact-map {
    width: 100%;
    height: 400px;
    border: none;
    display: block;
    filter: grayscale(100%) contrast(1.2) brightness(0.7);
    transition: filter 0.3s ease;
}

.contact-map-wrapper:hover .contact-map {
    filter: grayscale(80%) contrast(1.1) brightness(0.8);
}

.contact-additional {
    margin-top: 2rem;
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
}

@media (min-width: 768px) {
    .contact-additional {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
}

.contact-additional-card {
    background-color: #0b0b0b;
    border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.05);
    padding: 1rem 1.25rem;
    position: relative;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 16px rgba(0,0,0,0.4);
    overflow: hidden;
}

.contact-additional-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #7f1d1d, transparent);
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: 2;
}

.contact-additional-card:hover {
    transform: translateY(-4px) scale(1.01);
    box-shadow: 0 8px 24px rgba(127, 29, 29, 0.2), 0 0 0 1px rgba(255,255,255,0.08);
    border-color: rgba(255,255,255,0.1);
}

.contact-additional-card:hover::before {
    opacity: 1;
}

.scotch-element {
    position: absolute;
    pointer-events: none;
    z-index: 10;
    opacity: 0.9;
    filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.5));
}

.scotch-top-left {
    top: -10px;
    left: -10px;
    transform: rotate(-15deg);
}

.scotch-top-right {
    top: -10px;
    right: -10px;
    transform: rotate(15deg);
}

.scotch-bottom-left {
    bottom: -10px;
    left: -10px;
    transform: rotate(15deg);
}

.scotch-bottom-right {
    bottom: -10px;
    right: -10px;
    transform: rotate(-15deg);
}

.scotch-center-top {
    top: -15px;
    left: 50%;
    transform: translateX(-50%) rotate(-5deg);
}

.contact-info-card {
    overflow: visible;
}

.contact-additional-title {
    color: #ffffff;
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-family: 'Roboto', sans-serif;
}

.contact-additional-title svg {
    width: 16px;
    height: 16px;
    fill: #7f1d1d;
}

.contact-additional-content {
    color: rgba(255,255,255,0.9);
    font-size: 0.8rem;
    line-height: 1.6;
    font-family: 'Roboto', sans-serif;
}

.contact-additional-content ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.contact-additional-content li {
    padding: 0.5rem 0;
    border-bottom: 1px solid rgba(127, 29, 29, 0.2);
}

.contact-additional-content li:last-child {
    border-bottom: none;
}

.contact-additional-content strong {
    color: #7f1d1d;
    font-weight: 700;
}


.grunge-element {
    position: absolute;
    pointer-events: none;
    z-index: 1;
    opacity: 0.4;
    filter: invert(1) grayscale(100%) brightness(1.5);
}

.grunge-element-1 {
    top: 3%;
    left: 2%;
    width: 250px;
    height: auto;
    transform: rotate(-15deg);
    opacity: 0.65;
}

.grunge-element-2 {
    top: 12%;
    right: 5%;
    width: 220px;
    height: auto;
    transform: rotate(12deg);
    opacity: 0.62;
}

.grunge-element-3 {
    top: 30%;
    left: 1%;
    width: 200px;
    height: auto;
    transform: rotate(-8deg);
    opacity: 0.68;
}

.grunge-element-4 {
    top: 45%;
    right: 3%;
    width: 280px;
    height: auto;
    transform: rotate(18deg);
    opacity: 0.61;
}

.grunge-element-5 {
    bottom: 25%;
    left: 5%;
    width: 240px;
    height: auto;
    transform: rotate(-10deg);
    opacity: 0.67;
}

.grunge-element-6 {
    bottom: 18%;
    right: 8%;
    width: 210px;
    height: auto;
    transform: rotate(14deg);
    opacity: 0.63;
}

.grunge-element-7 {
    top: 20%;
    left: 45%;
    width: 190px;
    height: auto;
    transform: rotate(-22deg);
    opacity: 0.59;
}

.grunge-element-8 {
    bottom: 35%;
    left: 48%;
    width: 260px;
    height: auto;
    transform: rotate(16deg);
    opacity: 0.7;
}

.grunge-element-9 {
    top: 55%;
    right: 15%;
    width: 180px;
    height: auto;
    transform: rotate(-9deg);
    opacity: 0.62;
}

.grunge-element-10 {
    top: 8%;
    left: 25%;
    width: 170px;
    height: auto;
    transform: rotate(11deg);
    opacity: 0.65;
}

.grunge-element-11 {
    top: 40%;
    right: 25%;
    width: 200px;
    height: auto;
    transform: rotate(-13deg);
    opacity: 0.61;
}

.grunge-element-12 {
    bottom: 12%;
    left: 30%;
    width: 220px;
    height: auto;
    transform: rotate(9deg);
    opacity: 0.67;
}

.grunge-element-13 {
    top: 65%;
    left: 15%;
    width: 190px;
    height: auto;
    transform: rotate(-16deg);
    opacity: 0.63;
}

.grunge-element-14 {
    bottom: 8%;
    right: 30%;
    width: 210px;
    height: auto;
    transform: rotate(13deg);
    opacity: 0.62;
}

.grunge-element-15 {
    top: 70%;
    left: 55%;
    width: 180px;
    height: auto;
    transform: rotate(-7deg);
    opacity: 0.65;
}

@media (max-width: 768px) {
    .contact-title {
        font-size: 3rem;
        letter-spacing: 4px;
    }
    
    .contact-map {
        height: 300px;
    }
    
    .contact-grunge-overlay {
        font-size: 4rem;
        top: 5%;
        right: 0;
    }
    
    .grunge-element {
        opacity: 0.08;
    }
    
    .grunge-element-1,
    .grunge-element-2,
    .grunge-element-3,
    .grunge-element-4,
    .grunge-element-5,
    .grunge-element-6,
    .grunge-element-7,
    .grunge-element-8,
    .grunge-element-9,
    .grunge-element-10,
    .grunge-element-11,
    .grunge-element-12,
    .grunge-element-13,
    .grunge-element-14,
    .grunge-element-15 {
        width: 120px;
        opacity: 0.15;
    }
}
</style>

<div class="contact-container">
    <div class="contact-wrapper">
        <div class="contact-header">
            <h1 class="contact-title">CONTACT</h1>
            <div class="contact-divider"></div>
        </div>

        <div class="contact-content">
            <div class="contact-info">
                <div class="contact-info-card">
                    <div class="contact-info-header">
                        <div class="contact-info-icon">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                            </svg>
                        </div>
                        <div class="contact-info-label">EMAIL</div>
                    </div>
                    <div class="contact-info-value">
                        <a href="mailto:contact@larsen.fr">contact@larsen.fr</a>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="contact-info-header">
                        <div class="contact-info-icon">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                            </svg>
                        </div>
                        <div class="contact-info-label">TÉLÉPHONE</div>
                    </div>
                    <div class="contact-info-value">
                        <a href="tel:+33321461000">03 21 46 10 00</a>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="contact-info-header">
                        <div class="contact-info-icon">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="contact-info-label">ADRESSE</div>
                    </div>
                    <div class="contact-info-value">
                        IUT de Lens<br>
                        Rue de l'Université<br>
                        62300 Lens, France
                    </div>
                </div>
            </div>

            <div class="contact-map-section">
                <h3 class="contact-map-title">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                    </svg>
                    LOCALISATION
                </h3>
                <div class="contact-map-wrapper">
                    <iframe 
                        class="contact-map"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2530.5!2d2.8319!3d50.4286!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47dd308a0e5b5c5b%3A0x8b5b5b5b5b5b5b5b!2sIUT%20de%20Lens!5e0!3m2!1sfr!2sfr!4v1234567890"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Localisation IUT de Lens">
                    </iframe>
                </div>
            </div>
        </div>

        <div class="contact-additional">
            <div class="contact-additional-card">
                <h3 class="contact-additional-title">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                    </svg>
                    HORAIRES
                </h3>
                <div class="contact-additional-content">
                    <ul>
                        <li><strong>LUNDI - VENDREDI:</strong> 8H00 - 18H00</li>
                        <li><strong>SAMEDI:</strong> 9H00 - 13H00</li>
                        <li><strong>DIMANCHE:</strong> FERMÉ</li>
                    </ul>
                </div>
            </div>

            <div class="contact-additional-card">
                <h3 class="contact-additional-title">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z"/>
                        <path d="M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z"/>
                    </svg>
                    RÉSEAUX
                </h3>
                <div class="contact-additional-content">
                    <p>SUIVEZ <strong>LARSEN</strong> SUR NOS RÉSEAUX SOCIAUX POUR RESTER INFORMÉ DES DERNIÈRES ACTUALITÉS ET TENDANCES.</p>
                    <ul style="margin-top: 1rem;">
                        <li><strong>FACEBOOK:</strong> @LARSENOFFICIAL</li>
                        <li><strong>TWITTER:</strong> @LARSENNEWS</li>
                        <li><strong>INSTAGRAM:</strong> @LARSEN_OFFICIAL</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
