@extends("layout.app")


@section('contenu')
<style>
.articles-container {
   background-color: #000000;
   min-height: 100vh;
   padding: 3rem 0;
}


.articles-wrapper {
   max-width: 1400px;
   margin: 0 auto;
   padding: 0 2rem;
}


.articles-header {
   text-align: center;
   margin-bottom: 4rem;
}


.articles-title {
   color: #ffffff;
   font-size: 3rem;
   font-weight: 700;
   text-transform: uppercase;
   letter-spacing: 4px;
   margin-bottom: 1rem;
}


.articles-divider {
   width: 80px;
   height: 3px;
   background-color: #7f1d1d;
   margin: 0 auto;
}


.articles-grid {
   display: grid;
   grid-template-columns: 1fr;
   gap: 2rem;
}


@media (min-width: 768px) {
   .articles-grid {
       grid-template-columns: repeat(2, 1fr);
       gap: 2rem;
   }
}


@media (min-width: 1024px) {
   .articles-grid {
       grid-template-columns: repeat(3, 1fr);
       gap: 2rem;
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
               <h1 class="articles-title">Articles</h1>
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


