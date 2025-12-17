@extends("layout.app")

@section('contenu')
<style>
.articles-container {
   background: linear-gradient(180deg, #000000 0%, #0a0a0a 100%);
   min-height: 100vh;
   padding: 4rem 0;
}


.articles-wrapper {
   max-width: 1400px;
   margin: 0 auto;
   padding: 0 2rem;
}


.articles-header {
   text-align: center;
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
   font-weight: 700;
   font-family: 'Coluna', sans-serif;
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
   background: linear-gradient(90deg, transparent, #7f1d1d, transparent);
   margin: 0 auto;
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
</style>




<div class="articles-container">
  <div class="articles-wrapper">
      @if(count($articles) > 0)
          <div class="articles-header">
              <h1 class="articles-title">Top Tendances</h1>
              <div class="articles-divider"></div>
          </div>
        
          <div class="articles-grid">
              @foreach($articles as $article)
                  <x-article.article-card :article="$article" />
              @endforeach
          </div>
      @else
          <div class="articles-empty">
              Aucun article disponible
          </div>
      @endif
  </div>
</div>
@endsection


