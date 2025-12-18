@extends("layout.app")

@section('title', 'À propos')

@section('contenu')
 <style>
@font-face {
    font-family: 'Zaza';
    src: url('{{ asset("fonts/ZazaZipGongh-Regular.ttf") }}') format('truetype');
    font-weight: normal;
    font-style: normal;
}

.apropos-wrapper {
     background: #000000;
     min-height: 100vh;
     padding: 4rem 0;
     position: relative;
     overflow: visible;
}

.apropos-wrapper::before {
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

.apropos-wrapper::after {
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

.apropos-container {
     max-width: 1200px;
     margin: 0 auto;
     padding: 0 1.5rem;
     position: relative;
     z-index: 1;
}

.apropos-header {
     margin-bottom: 4rem;
     position: relative;
     text-align: left;
}

.apropos-title {
     color: #ffffff;
     font-size: 5rem;
     font-weight: 900;
     font-family: 'Zaza', sans-serif;
     text-transform: uppercase;
     letter-spacing: 8px;
     margin: 0;
     line-height: 1;
     text-shadow: 2px 2px 0px #7f1d1d;
     position: relative;
     display: inline-block;
}

.apropos-divider {
     width: 200px;
     height: 3px;
     background: #7f1d1d;
     margin-top: 1rem;
     box-shadow: 0 0 10px rgba(127, 29, 29, 0.8);
}





.apropos-content {
   display: grid;
   grid-template-columns: 1fr;
   gap: 2rem;
   margin-bottom: 3rem;
}

@media (min-width: 1024px) {
   .apropos-content {
       grid-template-columns: 1fr 1fr;
       gap: 3rem;
   }
}

.apropos-card {
   background-color: #0b0b0b;
   border-radius: 16px;
   border: 1px solid rgba(255,255,255,0.05);
   padding: 2.5rem;
   position: relative;
   transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
   box-shadow: 0 8px 32px rgba(0,0,0,0.4);
   overflow: hidden;
}

.apropos-card::before {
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

.apropos-card:hover {
   transform: translateY(-8px) scale(1.02);
   box-shadow: 0 24px 64px rgba(127, 29, 29, 0.3), 0 0 0 1px rgba(255,255,255,0.1);
   border-color: rgba(255,255,255,0.12);
}

.apropos-card:hover::before {
   opacity: 1;
}

.apropos-card h2 {
   font-family: 'Roboto', sans-serif;
   font-size: 1.5rem;
   margin-top: 0;
   margin-bottom: 1.5rem;
   color: #ffffff;
   border-bottom: 2px solid rgba(127, 29, 29, 0.3);
   padding-bottom: 0.75rem;
   text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
   position: relative;
   font-weight: 700;
   text-transform: uppercase;
   letter-spacing: 2px;
}

.apropos-card h2::after {
   content: '';
   position: absolute;
   bottom: -2px;
   left: 0;
   width: 60px;
   height: 2px;
   background: #7f1d1d;
   box-shadow: 0 0 10px rgba(127, 29, 29, 0.8);
}

.apropos-card p {
   margin-bottom: 1.5rem;
   color: rgba(255,255,255,0.9);
   font-size: 1rem;
   line-height: 1.8;
   text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
}

.apropos-card .clash {
   font-weight: bold;
   color: #7f1d1d;
   text-shadow: 0 0 5px rgba(127, 29, 29, 0.5);
}

.apropos-card ul {
   margin-left: 1.5rem;
   margin-bottom: 1.5rem;
   list-style: none;
   padding: 0;
}

.apropos-card ul li {
   margin-bottom: 0.75rem;
   color: rgba(255,255,255,0.9);
   line-height: 1.8;
   position: relative;
   padding-left: 1.5rem;
}

.apropos-card ul li::before {
   content: '→';
   position: absolute;
   left: 0;
   color: #7f1d1d;
   font-weight: bold;
}

.apropos-card .note {
   font-size: 0.9rem;
   color: rgba(255, 255, 255, 0.7);
   font-style: italic;
   border-left: 2px solid #7f1d1d;
   padding-left: 1.25rem;
   margin-top: 1.5rem;
   padding-top: 0.5rem;
   padding-bottom: 0.5rem;
   background: rgba(127, 29, 29, 0.05);
   border-radius: 4px;
}

.apropos-intro {
   text-align: left;
   margin-bottom: 4rem;
   padding: 2.5rem 2.5rem;
   background-color: #000000;
   border-radius: 12px;
   border: 1px solid rgba(255,255,255,0.05);
   position: relative;
   overflow: hidden;
   box-shadow: 0 8px 32px rgba(0,0,0,0.4);
}

.apropos-intro::before {
   content: '';
   position: absolute;
   top: 0;
   left: 0;
   right: 0;
   height: 2px;
   background: #7f1d1d;
   opacity: 1;
   z-index: 2;
}

.apropos-intro-text {
   color: #ffffff;
   font-size: 1.1rem;
   line-height: 1.8;
   font-family: 'Roboto', sans-serif;
   margin: 0;
   text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
}

.apropos-intro-text .highlight {
   color: #7f1d1d;
   font-weight: 700;
   text-shadow: 0 0 10px rgba(127, 29, 29, 0.6);
}

.apropos-image-section {
   margin: 3rem 0;
   display: grid;
   grid-template-columns: 1fr;
   gap: 2rem;
}

@media (min-width: 768px) {
   .apropos-image-section {
       grid-template-columns: repeat(3, 1fr);
   }
}

.apropos-image-card {
   position: relative;
   border-radius: 12px;
   overflow: hidden;
   aspect-ratio: 4/3;
   background-color: #0b0b0b;
   border: 1px solid rgba(255,255,255,0.05);
   transition: all 0.4s ease;
}

.apropos-image-card img {
   width: 100%;
   height: 100%;
   object-fit: cover;
   filter: grayscale(100%) contrast(1.2) brightness(0.6);
   transition: all 0.4s ease;
}

.apropos-image-card:hover {
   transform: translateY(-5px);
   box-shadow: 0 16px 48px rgba(127, 29, 29, 0.3);
   border-color: rgba(127, 29, 29, 0.5);
}

.apropos-image-card:hover img {
   filter: grayscale(60%) contrast(1.1) brightness(0.7);
   transform: scale(1.1);
}

.apropos-quote {
   margin: 4rem 0;
   text-align: center;
   padding: 3rem 2rem;
   position: relative;
}

.apropos-quote-text {
   color: #ffffff;
   font-size: 1.8rem;
   font-weight: 700;
   font-family: 'Zaza', sans-serif;
   font-style: italic;
   line-height: 1.6;
   text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
   position: relative;
   padding: 2rem;
   background: rgba(11, 11, 11, 0.6);
   border-radius: 16px;
   border: 1px solid rgba(127, 29, 29, 0.3);
    letter-spacing: 5px;

}

.apropos-quote-text::before {
   content: '"';
   position: absolute;
   top: -10px;
   left: 10px;
   font-size: 4rem;
   color: #7f1d1d;
   opacity: 0.3;
   font-family: 'Zaza', sans-serif;
}

.apropos-quote-text::after {
   content: '"';
   position: absolute;
   bottom: -30px;
   right: 10px;
   font-size: 4rem;
   color: #7f1d1d;
   opacity: 0.3;
   font-family: 'Zaza', sans-serif;
}

.apropos-quote-author {
   margin-top: 1.5rem;
   color: rgba(255,255,255,0.6);
   font-size: 0.9rem;
   text-transform: uppercase;
   letter-spacing: 2px;
   font-family: 'Roboto', sans-serif;
}
.apropos-card2 {
    grid-column: 1 / -1;
    background-color: #0b0b0b;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.05);
    padding: 2.5rem;
    position: relative;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 8px 32px rgba(0,0,0,0.4);
    overflow: hidden;
}

.apropos-card2::before {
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

.apropos-card2:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 24px 64px rgba(127, 29, 29, 0.3), 0 0 0 1px rgba(255,255,255,0.1);
    border-color: rgba(255,255,255,0.12);
}

.apropos-card2:hover::before {
    opacity: 1;
}

.apropos-card2 h2 {
    font-family: 'Roboto', sans-serif;
    font-size: 1.5rem;
    margin-top: 0;
    margin-bottom: 1.5rem;
    color: #ffffff;
    border-bottom: 2px solid rgba(127, 29, 29, 0.3);
    padding-bottom: 0.75rem;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
    position: relative;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.apropos-card2 h2::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 60px;
    height: 2px;
    background: #7f1d1d;
    box-shadow: 0 0 10px rgba(127, 29, 29, 0.8);
}

.apropos-card2 p {
    margin-bottom: 1.5rem;
    color: rgba(255,255,255,0.9);
    font-size: 1rem;
    line-height: 1.8;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
}

.apropos-card2 .clash {
    font-weight: bold;
    color: #7f1d1d;
    text-shadow: 0 0 5px rgba(127, 29, 29, 0.5);
}

.apropos-card2 ul {
    margin-left: 1.5rem;
    margin-bottom: 1.5rem;
    list-style: none;
    padding: 0;
}

.apropos-card2 ul li {
    margin-bottom: 0.75rem;
    color: rgba(255,255,255,0.9);
    line-height: 1.8;
    position: relative;
    padding-left: 1.5rem;
}

.apropos-card2 ul li::before {
    content: '→';
    position: absolute;
    left: 0;
    color: #7f1d1d;
    font-weight: bold;
}

.apropos-card2 .note {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.7);
    font-style: italic;
    border-left: 2px solid #7f1d1d;
    padding-left: 1.25rem;
    margin-top: 1.5rem;
    padding-top: 0.5rem;
    padding-bottom: 0.5rem;
    background: rgba(127, 29, 29, 0.05);
    border-radius: 4px;
}
.apropos-card2 .team-columns {
    display: grid;
    grid-template-columns: 1fr; /* 1 colonne par défaut sur mobile */
    gap: 2rem;
    margin-top: 1.5rem;
}

.apropos-card2 .team-column h3 {
    color: #7f1d1d;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 1rem;
    font-family: 'Roboto', sans-serif;
}

.apropos-card2 .team-column ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.apropos-card2 .team-column ul li {
    position: relative;
    padding-left: 1.5rem;
    margin-bottom: 0.5rem;
    color: rgba(255,255,255,0.9);
}

.apropos-card2 .team-column ul li::before {
    content: '→';
    position: absolute;
    left: 0;
    color: #7f1d1d;
    font-weight: bold;
}

/* Pour les écrans larges : deux colonnes */
@media (min-width: 768px) {
    .apropos-card2 .team-columns {
        grid-template-columns: 1fr 1fr;
    }
}


 </style>


<div class="apropos-wrapper">
<div class="apropos-container">
    <div class="apropos-header">
        <h1 class="apropos-title">À PROPOS</h1>
        <div class="apropos-divider"></div>
    </div>

    <div class="apropos-intro">
        <p class="apropos-intro-text">
            <span class="highlight">LARSEN_</span> n'est pas qu'un site. C'est une révolte contre la récupération d'un mouvement qui a<br>
            changé la musique à jamais. Ici, on célèbre le grunge dans toute sa <span class="highlight">brutalité</span>, sa <span class="highlight">sincérité</span> et<br>
            son <span class="highlight">héritage</span>.
        </p>
    </div>

    <div class="apropos-content">
        <div class="apropos-card">
            <h2>Pourquoi Larsen_ existe</h2>
            <p>
                <span class="clash">Larsen_</span> est né d'un ras-le-bol profond. 
                Ras-le-bol du grunge réduit à un simple logo sur un t-shirt vendu en masse. 
                Ras-le-bol des playlists "90s vibes" sans contexte, sans histoire, sans l'âme qui a fait de ce mouvement une révolution.
            </p>
            <p>
                Ici, on parle de <span class="clash">grunge comme d'un mouvement vivant</span>, pas comme d'une relique du passé. 
                Sale. Humain. Brutalement honnête. Inconfortable parfois. 
                Pas comme un produit fini prêt à être consommé, mais comme une force qui continue de résonner.
            </p>
            <p>
                <span class="clash">Larsen_</span>, c'est un espace de discussion entre passionnés. 
                Pas une leçon. Pas un musée. 
                Un endroit où le bruit a encore le droit de saturer, où les guitares distordues trouvent leur place, 
                et où chaque article raconte une histoire qui mérite d'être entendue.
            </p>
        </div>

        <div class="apropos-card">
            <h2>Notre vision du grunge</h2>
            <p>
                Le grunge n'est pas juste un son. 
                C'est une <span class="clash">rupture</span> avec tout ce qui existait avant.
            </p>
            <p>
                <span class="clash">Seattle, milieu des années 80.</span> 
                Une scène isolée du reste du monde. Des groupes fauchés qui répétaient dans des garages. 
                Des amplis poussés trop fort. Des vies pas vraiment en ordre. 
                Une génération qui refusait le rêve américain.
            </p>
            <p>
                Musicalement, c'est un bâtard assumé, un mélange explosif de :
            </p>
            <ul>
                <li>L'urgence brute et la colère du punk hardcore</li>
                <li>La lourdeur poisseuse du heavy metal façon Black Sabbath</li>
                <li>L'attitude DIY de l'underground américain</li>
                <li>La mélodie pop cachée sous les distorsions</li>
            </ul>
            <p>
                Et surtout, des textes qui parlent de ce que beaucoup préféraient taire : 
                l'aliénation, la dépression, l'addiction, le sentiment d'être coincé dans un monde qui ne vous comprend pas.
            </p>
            <p class="note">
                Génération X. Pas de futur promis. Pas de glamour non plus. Juste la vérité, crue et sans fard.
            </p>
        </div>
        <div class="apropos-card2">
            <h2>Membres de l'équipe Hover-Kiffer</h2>
            <div class="team-columns">
                <div class="team-column">
                    <h3>Back-end</h3>
                    <ul>
                        <li>Hugo Cossart</li>
                        <li>Loick Davi</li>
                        <li>Mathis Poirier</li>
                    </ul>
                </div>
                <div class="team-column">
                    <h3>Front-end</h3>
                    <ul>
                        <li>Clementine Jasiak</li>
                        <li>Bylel Dehas</li>
                        <li>Manon Drumez</li>
                        <li>Nathan Roelofs</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <div class="apropos-quote">
        <div class="apropos-quote-text">
            Le grunge n'est pas mort. Il vit dans chaque distorsion, chaque texte qui dérange, chaque note qui refuse de se conformer.
        </div>
        <div class="apropos-quote-author">— LARSEN_</div>
    </div>

    <!-- Photo de l'équipe en grand -->
    <div class="apropos-team-image" style="margin: 4rem 0; text-align: center;">
        <div style="display: inline-block; border-radius: 16px; overflow: hidden; max-width: 800px; width: 100%; box-shadow: 0 16px 48px rgba(127, 29, 29, 0.3);">
            <img src="{{ asset('images/photo_equipe_larsen.png') }}"
                 alt="Équipe Larsen_"
                 style="width: 100%; height: auto; object-fit: cover; filter: grayscale(30%) contrast(1.1) brightness(0.9); transition: all 0.4s ease;">
        </div>
    </div>

    <div class="apropos-image-section">
        <div class="apropos-image-card">
            <img src="{{ asset('images/article1.png') }}" alt="Grunge">
        </div>
        <div class="apropos-image-card">
            <img src="{{ asset('images/article2.png') }}" alt="Grunge">
        </div>
        <div class="apropos-image-card">
            <img src="{{ asset('images/article3.png') }}" alt="Grunge">
        </div>
    </div>
</div>
</div>


@endsection
