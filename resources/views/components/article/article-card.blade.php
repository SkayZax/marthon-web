@props(['article'])



    <small>
        {{ $article->created_at->format('d/m/Y') }} — {{ $article->nb_vues }} vues —
        {{ $article->en_ligne ? 'en ligne ' : 'pas en ligne ' }} —
        {{ $article->user->name ?? 'User '.$article->user_id }}
    </small>

    @if($article->image)
        <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}" style="display:block; margin: 10px 0; max-width: 200px;">
    @endif

    <p><strong>{{ $article->resume }}</strong></p>

    <ul>





        @if($article->rythme)
            <a href="{{ route('articles.rythme', ['id' => $article->rythme_id]) }}">
            <li>Rythme : {{ $article->rythme->texte ?? 'N/A' }}</li>
            </a>

        @endif
        <li>Accessibilité : {{ $article->accessibilite->texte ?? 'N/A' }}</li>
        <li>Conclusion : {{ $article->conclusion->texte ?? 'N/A' }}</li>
    </ul>

    <details>
        <summary>Lire le contenu</summary>
        <p>{{$article->texte}}</p>
    </details>
=======
<style>
.article-card {
   background-color: #0a0a0a;
   border: 1px solid rgba(255, 255, 255, 0.08);
   border-radius: 8px;
   transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
   overflow: hidden;
   position: relative;
   display: flex;
   flex-direction: column;
   height: 100%;
}



.article-card::after {
   content: '';
   position: absolute;
   top: 0;
   left: 0;
   right: 0;
   bottom: 0;
   background: linear-gradient(180deg, rgba(127, 29, 29, 0) 0%, rgba(127, 29, 29, 0.05) 100%);
   opacity: 0;
   transition: opacity 0.4s ease;
   pointer-events: none;
}


.article-card:hover {
   border-color: rgba(255, 255, 255, 0.2);
   box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(127, 29, 29, 0.3);
   transform: translateY(-8px);
}


.article-card:hover::after {
   opacity: 1;
}


.article-image-wrapper {
   position: relative;
   width: 100%;
   height: 240px;
   overflow: hidden;
   background-color: #1a1a1a;
   border-radius: 8px 8px 0 0;
}


.article-image-wrapper img {
   width: 100%;
   height: 100%;
   object-fit: cover;
   transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}


.article-card:hover .article-image-wrapper img {
   transform: scale(1.1);
}


.article-image-overlay {
   position: absolute;
   top: 0;
   left: 0;
   right: 0;
   bottom: 0;
   background: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.7) 100%);
   opacity: 0.6;
}


.article-badge-overlay {
   position: absolute;
   top: 1rem;
   right: 1rem;
   z-index: 10;
}


.article-badge {
   background-color: #7f1d1d;
   color: #ffffff;
   padding: 0.4rem 0.8rem;
   font-size: 0.7rem;
   text-transform: uppercase;
   letter-spacing: 1.5px;
   font-weight: 700;
   border: 1px solid rgba(255, 255, 255, 0.2);
}


.article-content {
   padding: 1.75rem;
   flex: 1;
   display: flex;
   flex-direction: column;
}


.article-title {
   color: #ffffff;
   font-size: 1.5rem;
   font-weight: 700;
   text-transform: uppercase;
   letter-spacing: 1.5px;
   margin: 0 0 1rem 0;
   line-height: 1.3;
   display: -webkit-box;
   -webkit-line-clamp: 2;
   -webkit-box-orient: vertical;
   overflow: hidden;
}


.article-meta {
   display: flex;
   flex-wrap: wrap;
   align-items: center;
   gap: 1rem;
   color: rgba(255, 255, 255, 0.6);
   font-size: 0.75rem;
   margin-bottom: 1.25rem;
   padding-bottom: 1rem;
   border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}


.article-meta-item {
   display: flex;
   align-items: center;
   gap: 0.4rem;
}


.article-meta-item svg {
   width: 14px;
   height: 14px;
   fill: currentColor;
   opacity: 0.7;
}


.article-resume {
   color: rgba(255, 255, 255, 0.85);
   font-weight: 400;
   margin-bottom: 1.25rem;
   font-size: 0.9rem;
   line-height: 1.6;
   display: -webkit-box;
   -webkit-line-clamp: 3;
   -webkit-box-orient: vertical;
   overflow: hidden;
   flex: 1;
}


.article-info-grid {
   display: grid;
   grid-template-columns: repeat(3, 1fr);
   gap: 0.5rem;
   margin-bottom: 1.25rem;
}


.article-info-item {
   border-left: 2px solid #7f1d1d;
   padding-left: 0.75rem;
   padding-top: 0.5rem;
   padding-bottom: 0.5rem;
   background-color: rgba(255, 255, 255, 0.02);
   transition: all 0.3s ease;
}


.article-info-item:hover {
   background-color: rgba(255, 255, 255, 0.05);
   border-left-color: #991b1b;
}


.article-info-label {
   font-size: 0.65rem;
   text-transform: uppercase;
   letter-spacing: 1px;
   font-weight: 700;
   color: #7f1d1d;
   margin-bottom: 0.2rem;
}


.article-info-value {
   color: rgba(255, 255, 255, 0.8);
   font-size: 0.75rem;
   white-space: nowrap;
   overflow: hidden;
   text-overflow: ellipsis;
}


.article-details {
   margin-bottom: 1.25rem;
}


.article-details summary {
   color: rgba(255, 255, 255, 0.9);
   font-size: 0.75rem;
   text-transform: uppercase;
   letter-spacing: 1.5px;
   cursor: pointer;
   font-weight: 700;
   padding: 0.6rem 0;
   border-top: 1px solid rgba(255, 255, 255, 0.08);
   border-bottom: 1px solid rgba(255, 255, 255, 0.08);
   display: flex;
   align-items: center;
   justify-content: space-between;
   transition: color 0.3s ease;
   list-style: none;
}


.article-details summary::-webkit-details-marker {
   display: none;
}


.article-details summary:hover {
   color: #7f1d1d;
}


.article-details summary svg {
   width: 16px;
   height: 16px;
   transition: transform 0.3s ease;
}


.article-details[open] summary svg {
   transform: rotate(180deg);
}


.article-details-content {
   margin-top: 0.75rem;
   padding-top: 0.75rem;
   border-top: 1px solid rgba(255, 255, 255, 0.08);
}


.article-details-text {
   color: rgba(255, 255, 255, 0.75);
   line-height: 1.7;
   font-size: 0.85rem;
}


.article-footer {
   margin-top: auto;
   padding-top: 1rem;
   border-top: 1px solid rgba(255, 255, 255, 0.08);
}


.article-link {
   display: inline-flex;
   align-items: center;
   gap: 0.5rem;
   background-color: transparent;
   border: 1.5px solid rgba(255, 255, 255, 0.3);
   color: #ffffff;
   padding: 0.65rem 1.5rem;
   font-size: 0.75rem;
   text-transform: uppercase;
   letter-spacing: 1.5px;
   font-weight: 600;
   text-decoration: none;
   transition: all 0.3s ease;
   width: 100%;
   justify-content: center;
}


.article-link:hover {
   background-color: #ffffff;
   color: #000000;
   border-color: #ffffff;
}


.article-link svg {
   width: 14px;
   height: 14px;
   stroke: currentColor;
   fill: none;
   stroke-width: 2.5;
   stroke-linecap: round;
   stroke-linejoin: round;
}
</style>


<article class="article-card">
   <div class="article-image-wrapper">
       @if($article->image)
           <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}">
       @else
           <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%); display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,0.3); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 2px;">Pas d'image</div>
       @endif
       <div class="article-image-overlay"></div>
       @if($article->en_ligne)
           <div class="article-badge-overlay">
               <span class="article-badge">En ligne</span>
           </div>
       @endif
   </div>


   <div class="article-content">
       <h2 class="article-title">{{ $article->titre }}</h2>


       <div class="article-meta">
           <span class="article-meta-item">
               <svg fill="currentColor" viewBox="0 0 20 20">
                   <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
               </svg>
               {{ $article->created_at->format('d/m/Y') }}
           </span>
           <span class="article-meta-item">
               <svg fill="currentColor" viewBox="0 0 20 20">
                   <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                   <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
               </svg>
               {{ $article->nb_vues }} vues
           </span>
           <span class="article-meta-item">
               <svg fill="currentColor" viewBox="0 0 20 20">
                   <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
               </svg>
               {{ $article->user->name ?? 'User '.$article->user_id }}
           </span>
       </div>


       <p class="article-resume">{{ $article->resume }}</p>


       <div class="article-info-grid">
           <div class="article-info-item">
               <div class="article-info-label">Rythme</div>
               <div class="article-info-value">{{ $article->rythme->texte ?? 'N/A' }}</div>
           </div>
           <div class="article-info-item">
               <div class="article-info-label">Accessibilité</div>
               <div class="article-info-value">{{ $article->accessibilite->texte ?? 'N/A' }}</div>
           </div>
           <div class="article-info-item">
               <div class="article-info-label">Conclusion</div>
               <div class="article-info-value">{{ $article->conclusion->texte ?? 'N/A' }}</div>
           </div>
       </div>


       <details class="article-details">
           <summary>
               <span>Lire le contenu</span>
               <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
               </svg>
           </summary>
           <div class="article-details-content">
               <p class="article-details-text">{{$article->texte}}</p>
           </div>
       </details>


       <div class="article-footer">
           <a href="{{ route('articles.show', $article->id) }}" class="article-link">
               Voir l'article
               <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
               </svg>
           </a>
       </div>
   </div>
</article>
