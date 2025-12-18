@extends("layout.app")

@section('title', 'Larsen_')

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

.load-more-container {
   text-align: center;
   margin-top: 4rem;
   animation: fadeInUp 1s ease 0.4s both;
}

.load-more-btn {
   background-color: #0b0b0b;
   border: 1px solid rgba(255,255,255,0.1);
   color: #ffffff;
   padding: 1rem 2.5rem;
   font-size: 0.9rem;
   text-transform: uppercase;
   letter-spacing: 2px;
   font-weight: 600;
   font-family: 'Roboto', sans-serif;
   cursor: pointer;
   border-radius: 8px;
   transition: all 0.3s ease;
   position: relative;
   overflow: hidden;
}

.load-more-btn::before {
   content: '';
   position: absolute;
   top: 0;
   left: 0;
   right: 0;
   height: 2px;
   background: linear-gradient(90deg, #7f1d1d, transparent);
   opacity: 0;
   transition: opacity 0.3s ease;
}

.load-more-btn:hover {
   transform: translateY(-4px);
   box-shadow: 0 12px 32px rgba(127, 29, 29, 0.3);
   border-color: rgba(255,255,255,0.2);
   background-color: #0f0f0f;
}

.load-more-btn:hover::before {
   opacity: 1;
}

.load-more-btn:disabled {
   opacity: 0.5;
   cursor: not-allowed;
   transform: none;
}

.load-more-btn.loading {
   opacity: 0.7;
   cursor: wait;
}

.filters-form {
   margin-bottom: 4rem;
   padding: 2rem;
   background-color: #0b0b0b;
   border: 1px solid rgba(255,255,255,0.05);
   border-radius: 16px;
   display: flex;
   flex-wrap: wrap;
   gap: 1.5rem;
   align-items: flex-end;
   animation: fadeInDown 0.8s ease;
   position: relative;
   overflow: hidden;
}

.filters-form::before {
   content: '';
   position: absolute;
   top: 0;
   left: 0;
   right: 0;
   height: 2px;
   background: linear-gradient(90deg, #7f1d1d, transparent);
   opacity: 0.6;
}

.filter-group {
   flex: 1;
   min-width: 200px;
   display: flex;
   flex-direction: column;
   gap: 0.5rem;
}

.filter-group label {
   color: rgba(255,255,255,0.7);
   font-size: 0.75rem;
   text-transform: uppercase;
   letter-spacing: 1.5px;
   font-weight: 600;
   font-family: 'Roboto', sans-serif;
}

.filter-group input,
.filter-group select {
   background-color: #000000;
   border: 1px solid rgba(255,255,255,0.1);
   color: #ffffff;
   padding: 0.875rem 1.25rem;
   font-size: 0.9rem;
   font-family: 'Roboto', sans-serif;
   border-radius: 8px;
   transition: all 0.3s ease;
   width: 100%;
}

.filter-group input::placeholder {
   color: rgba(255,255,255,0.4);
}

.filter-group input:focus,
.filter-group select:focus {
   outline: none;
   border-color: #7f1d1d;
   box-shadow: 0 0 0 2px rgba(127, 29, 29, 0.2);
   background-color: #0a0a0a;
}

.filter-group input:hover,
.filter-group select:hover {
   border-color: rgba(255,255,255,0.15);
   background-color: #0a0a0a;
}

.filter-group select {
   cursor: pointer;
   appearance: none;
   background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23ffffff' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
   background-repeat: no-repeat;
   background-position: right 1rem center;
   padding-right: 2.5rem;
}

.filter-group select option {
   background-color: #0b0b0b;
   color: #ffffff;
   padding: 0.5rem;
}

.filter-submit-btn {
   background-color: #7f1d1d;
   border: 1px solid #7f1d1d;
   color: #ffffff;
   padding: 0.875rem 2rem;
   font-size: 0.9rem;
   text-transform: uppercase;
   letter-spacing: 2px;
   font-weight: 600;
   font-family: 'Roboto', sans-serif;
   cursor: pointer;
   border-radius: 8px;
   transition: all 0.3s ease;
   position: relative;
   overflow: hidden;
   white-space: nowrap;
}

.filter-submit-btn::before {
   content: '';
   position: absolute;
   top: 0;
   left: -100%;
   width: 100%;
   height: 100%;
   background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
   transition: left 0.5s ease;
}

.filter-submit-btn:hover::before {
   left: 100%;
}

.filter-submit-btn:hover {
   background-color: #9a2525;
   border-color: #9a2525;
   transform: translateY(-2px);
   box-shadow: 0 8px 24px rgba(127, 29, 29, 0.4);
}

.filter-submit-btn:active {
   transform: translateY(0);
}

@media (max-width: 768px) {
   .filters-form {
      flex-direction: column;
      gap: 1.25rem;
   }
   
   .filter-group {
      min-width: 100%;
   }
   
   .filter-submit-btn {
      width: 100%;
   }
}
</style>

<div class="articles-container">
    <div class="articles-wrapper">

        <form method="GET" action="{{ route('articles.index') }}" class="filters-form">
            <div class="filter-group">
                <label for="search">Recherche</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Rechercher un article...">
            </div>

            <div class="filter-group">
                <label for="rythme_id">Rythme</label>
                <select id="rythme_id" name="rythme_id">
                    <option value="">Tous les rythmes</option>
                    @foreach($rythmes as $rythme)
                        <option value="{{ $rythme->id }}" @selected(request('rythme_id') == $rythme->id)>{{ $rythme->texte }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label for="accessibilite_id">Accessibilité</label>
                <select id="accessibilite_id" name="accessibilite_id">
                    <option value="">Toutes les accessibilités</option>
                    @foreach($accessibilites as $accessibilite)
                        <option value="{{ $accessibilite->id }}" @selected(request('accessibilite_id') == $accessibilite->id)>{{ $accessibilite->texte }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label for="conclusion_id">Conclusion</label>
                <select id="conclusion_id" name="conclusion_id">
                    <option value="">Toutes les conclusions</option>
                    @foreach($conclusions as $conclusion)
                        <option value="{{ $conclusion->id }}" @selected(request('conclusion_id') == $conclusion->id)>{{ $conclusion->texte }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="filter-submit-btn">FILTRER</button>
        </form>

        @if(count($articles) > 0)
            <div class="articles-header">
                <h1 class="articles-title">ARTICLES</h1>
                <div class="articles-divider"></div>
            </div>

            <div class="articles-grid" id="articles-grid">
                @foreach($articles as $index => $article)
                    <x-article.article-card :article="$article" :imageIndex="min($index + 1, 15)" />
                @endforeach
            </div>

            @if($totalArticles > count($articles))
                <div class="load-more-container">
                    <button class="load-more-btn" id="load-more-btn" data-offset="{{ count($articles) }}">
                        VOIR PLUS
                    </button>
                </div>
            @endif
        @else
            <div class="articles-empty">
                Aucun article disponible
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const loadMoreBtn = document.getElementById('load-more-btn');
    const articlesGrid = document.getElementById('articles-grid');
    let isLoading = false;

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            if (isLoading) return;
            
            isLoading = true;
            loadMoreBtn.classList.add('loading');
            loadMoreBtn.disabled = true;
            loadMoreBtn.textContent = 'CHARGEMENT...';

            const offset = parseInt(loadMoreBtn.dataset.offset);
            
            fetch(`{{ route('articles.load-more') }}?offset=${offset}`)
                .then(response => response.json())
                .then(data => {
                    if (data.html) {
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = data.html;
                        
                        while (tempDiv.firstChild) {
                            articlesGrid.appendChild(tempDiv.firstChild);
                        }
                        
                        loadMoreBtn.dataset.offset = offset + 3;
                        
                        if (!data.hasMore) {
                            loadMoreBtn.style.display = 'none';
                        } else {
                            loadMoreBtn.textContent = 'VOIR PLUS';
                            loadMoreBtn.disabled = false;
                            loadMoreBtn.classList.remove('loading');
                        }
                    } else {
                        loadMoreBtn.style.display = 'none';
                    }
                    
                    isLoading = false;
                })
                .catch(error => {
                    console.error('Error:', error);
                    loadMoreBtn.textContent = 'ERREUR';
                    isLoading = false;
                });
        });
    }
});
</script>
@endsection

