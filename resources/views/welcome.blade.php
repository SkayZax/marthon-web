@extends("layout.app")

@section('title', 'Accueil')

@section('contenu')
<style>
    
@font-face {
    font-family: 'Zaza';
    src: url('{{ asset("fonts/ZazaZipGongh-Regular.ttf") }}') format('truetype');
    font-weight: normal;
    font-style: normal;
}

.articles-container {
   background: #000000;
   min-height: 100vh;
   padding: 4rem 0;
   position: relative;
   overflow: visible;
}

.articles-container::before {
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

.articles-container::after {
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

.articles-wrapper {
   max-width: 1400px;
   margin: 0 auto;
   padding: 0 2rem;
   position: relative;
   z-index: 1;
}


.articles-header {
   text-align: left;
   margin-bottom: 5rem;
   animation: fadeInDown 0.8s ease;
}

.article-title {
    position: relative;   
}

.article-title::after {}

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


.articles-title {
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


.articles-divider {
   width: 100px;
   height: 4px;
   background: linear-gradient(90deg, #7f1d1d, transparent);
   margin: 0;
   border-radius: 2px;
   box-shadow: 0 0 20px rgba(127, 29, 29, 0.5);
}


.articles-grid {
   display: grid;
   grid-template-columns: 1fr;
   gap: 2.5rem;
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


@media (min-width: 768px) {
   .articles-grid {
       grid-template-columns: repeat(2, 1fr);
       gap: 2.5rem;
   }
}


@media (min-width: 1024px) {
   .articles-grid {
       grid-template-columns: repeat(3, 1fr);
       gap: 2.5rem;
   }
}




.articles-empty {
  text-align: center;
  padding: 5rem 2rem;
  color: #ffffff;
  font-size: 1.25rem;
  text-transform: uppercase;
  letter-spacing: 2px;
  opacity: 0.6;
}

.articles-section {
   margin-bottom: 6rem;
}

.articles-section:last-child {
   margin-bottom: 0;
}

.view-all-link {
   display: inline-flex;
   align-items: center;
   gap: 0.5rem;
   color: rgba(255,255,255,0.7);
   font-size: 0.85rem;
   text-transform: uppercase;
   letter-spacing: 2px;
   font-weight: 600;
   text-decoration: none;
   margin-top: 2rem;
   transition: all 0.3s ease;
   font-family: 'Roboto', sans-serif;
}

.view-all-link:hover {
   color: #7f1d1d;
   transform: translateX(5px);
}

.view-all-link svg {
   width: 16px;
   height: 16px;
   stroke: currentColor;
   fill: none;
   stroke-width: 2;
   transition: transform 0.3s ease;
}

.view-all-link:hover svg {
   transform: translateX(3px);
}

.stats-section {
   margin-bottom: 6rem;
}

.stats-grid {
   display: grid;
   grid-template-columns: 1fr;
   gap: 1rem;
   animation: fadeInUp 1s ease 0.4s both;
}

@media (min-width: 768px) {
   .stats-grid {
       grid-template-columns: repeat(2, 1fr);
   }
}

@media (min-width: 1024px) {
   .stats-grid {
       grid-template-columns: repeat(3, 1fr);
   }
}

.stat-card {
   background-color: #0b0b0b;
   border-radius: 8px;
   border: 1px solid rgba(255,255,255,0.05);
   padding: 1.25rem 1rem;
   text-align: center;
   transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
   box-shadow: 0 4px 16px rgba(0,0,0,0.4);
   position: relative;
   overflow: hidden;
}

.stat-card::before {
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

.stat-card:hover {
   transform: translateY(-4px) scale(1.01);
   box-shadow: 0 8px 24px rgba(127, 29, 29, 0.2), 0 0 0 1px rgba(255,255,255,0.08);
   border-color: rgba(255,255,255,0.1);
}

.stat-card:hover::before {
   opacity: 1;
}

.stat-icon {
   width: 40px;
   height: 40px;
   margin: 0 auto 0.75rem;
   background: #7f1d1d;
   border-radius: 6px;
   display: flex;
   align-items: center;
   justify-content: center;
   box-shadow: 0 0 10px rgba(127, 29, 29, 0.3);
}

.stat-icon svg {
   width: 20px;
   height: 20px;
   fill: #ffffff;
}

.stat-number {
   color: #ffffff;
   font-size: 1.75rem;
   font-weight: 900;
   font-family: 'Roboto', sans-serif;
   margin-bottom: 0.25rem;
   text-shadow: 0 0 10px rgba(127, 29, 29, 0.4);
   line-height: 1.2;
}

.stat-label {
   color: rgba(255,255,255,0.7);
   font-size: 0.7rem;
   text-transform: uppercase;
   letter-spacing: 1px;
   font-weight: 600;
   font-family: 'Roboto', sans-serif;
}
</style>

<div class="articles-container">
  <div class="articles-wrapper">
      @if(count($topTendances) > 0)
          <div class="articles-section">
              <div class="articles-header">
                  <h1 class="articles-title">Top Tendances</h1>
                  <div class="articles-divider"></div>
              </div>
            
              <div class="articles-grid">
                  @foreach($topTendances as $index => $article)
                      <x-article.article-card :article="$article" :imageIndex="min($index + 1, 15)" />
                  @endforeach
              </div>
          </div>
      @endif

      @if(count($recentArticles) > 0)
          <div class="articles-section">
              <div class="articles-header">
                  <h1 class="articles-title">Récents</h1>
                  <div class="articles-divider"></div>
              </div>
            
              <div class="articles-grid">
                  @foreach($recentArticles as $index => $article)
                      <x-article.article-card :article="$article" :imageIndex="min($index + 4, 15)" />
                  @endforeach
              </div>
          </div>
      @endif

      <div class="stats-section">
          <div class="articles-header">
              <h1 class="articles-title">LARSEN_ EN CHIFFRES</h1>
              <div class="articles-divider"></div>
          </div>
        
          <div class="stats-grid">
              <div class="stat-card">
                  <div class="stat-icon">
                      <svg viewBox="0 0 20 20">
                          <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                          <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                      </svg>
                  </div>
                  <div class="stat-number">{{ $totalArticles }}</div>
                  <div class="stat-label">Articles parus</div>
              </div>

              <div class="stat-card">
                  <div class="stat-icon">
                      <svg viewBox="0 0 20 20">
                          <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                          <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                      </svg>
                  </div>
                  <div class="stat-number">{{ number_format($totalVues, 0, ',', ' ') }}</div>
                  <div class="stat-label">Vues totales</div>
              </div>

              <div class="stat-card">
                  <div class="stat-icon">
                      <svg viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"/>
                      </svg>
                  </div>
                  <div class="stat-number">{{ number_format($totalAvis, 0, ',', ' ') }}</div>
                  <div class="stat-label">Commentaires</div>
              </div>
          </div>
      </div>

      @if(count($topTendances) == 0 && count($recentArticles) == 0)
          <div class="articles-empty">
              Aucun article disponible
          </div>
      @endif
  </div>
</div>
@endsection


