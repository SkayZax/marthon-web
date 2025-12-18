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
</style>

<div class="articles-container">
    <div class="articles-wrapper">

        {{-- Formulaire de recherche et filtres --}}
        <form method="GET" action="{{ route('articles.index') }}" class="mb-8 flex flex-col md:flex-row gap-4 items-start md:items-end">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un article..."
                       class="px-4 py-2 rounded-md border border-gray-300">
            </div>

            <div>
                <select name="rythme_id" class="px-4 py-2 rounded-md border border-gray-300">
                    <option value="">Tous les rythmes</option>
                    @foreach($rythmes as $rythme)
                        <option value="{{ $rythme->id }}" @selected(request('rythme_id') == $rythme->id)>{{ $rythme->texte }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="accessibilite_id" class="px-4 py-2 rounded-md border border-gray-300">
                    <option value="">Toutes les accessibilités</option>
                    @foreach($accessibilites as $accessibilite)
                        <option value="{{ $accessibilite->id }}" @selected(request('accessibilite_id') == $accessibilite->id)>{{ $accessibilite->texte }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="conclusion_id" class="px-4 py-2 rounded-md border border-gray-300">
                    <option value="">Toutes les conclusions</option>
                    @foreach($conclusions as $conclusion)
                        <option value="{{ $conclusion->id }}" @selected(request('conclusion_id') == $conclusion->id)>{{ $conclusion->texte }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <button type="submit" class="load-more-btn">Filtrer</button>
            </div>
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

