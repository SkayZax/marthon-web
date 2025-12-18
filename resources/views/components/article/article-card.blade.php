@props(['article', 'imageIndex' => null])


<style>
.article-card-wrapper {
   position: relative;
   margin-bottom: 1.25rem;
   overflow: visible;
}

.article-card {
    font-family: 'Roboto', sans-serif;
   background-color: #0b0b0b;
   border-radius: 16px;
   border: 1px solid rgba(255,255,255,0.05);
   transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
   overflow: hidden;
   position: relative;
   display: flex;
   flex-direction: column;
   height: 100%;
   box-shadow: 0 8px 32px rgba(0,0,0,0.4);
   cursor: pointer;
}


.article-card::before {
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


.article-card:hover {
   transform: translateY(-8px) scale(1.02);
   box-shadow: 0 24px 64px rgba(127, 29, 29, 0.3), 0 0 0 1px rgba(255,255,255,0.1);
   border-color: rgba(255,255,255,0.12);
}


.article-card:hover::before {
   opacity: 1;
}

.article-spike {
   position: absolute;
   background-color: #7f1d1d;
   z-index: 0;
   opacity: 0;
   transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
   pointer-events: none;
   filter: drop-shadow(0 4px 8px rgba(127, 29, 29, 0.4));
}

.article-card-wrapper:hover .article-spike {
   opacity: 0.8;
}

.article-spike-top-left {
   top: -15px;
   left: 20px;
   width: 30px;
   height: 30px;
   clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
   transform: translateY(-20px) rotate(-45deg);
}

.article-spike-top-right {
   top: -15px;
   right: 20px;
   width: 30px;
   height: 30px;
   clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
   transform: translateY(-20px) rotate(45deg);
}

.article-spike-bottom-left {
   bottom: -15px;
   left: 30px;
   width: 30px;
   height: 30px;
   clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
   transform: translateY(20px) rotate(135deg);
}

.article-spike-bottom-right {
   bottom: -15px;
   right: 30px;
   width: 30px;
   height: 30px;
   clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
   transform: translateY(20px) rotate(-135deg);
}

.article-spike-left-top {
   left: -15px;
   top: 25%;
   width: 30px;
   height: 30px;
   clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
   transform: translateX(-20px) rotate(90deg);
}

.article-spike-left-bottom {
   left: -15px;
   bottom: 25%;
   width: 30px;
   height: 30px;
   clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
   transform: translateX(-20px) rotate(90deg);
}

.article-spike-right-top {
   right: -15px;
   top: 25%;
   width: 30px;
   height: 30px;
   clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
   transform: translateX(20px) rotate(-90deg);
}

.article-spike-right-bottom {
   right: -15px;
   bottom: 25%;
   width: 30px;
   height: 30px;
   clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
   transform: translateX(20px) rotate(-90deg);
}

.article-card-wrapper:hover .article-spike-top-left {
   transform: translateY(0) rotate(-45deg);
   transition-delay: 0.1s;
}

.article-card-wrapper:hover .article-spike-top-right {
   transform: translateY(0) rotate(45deg);
   transition-delay: 0.15s;
}

.article-card-wrapper:hover .article-spike-bottom-left {
   transform: translateY(0) rotate(135deg);
   transition-delay: 0.2s;
}

.article-card-wrapper:hover .article-spike-bottom-right {
   transform: translateY(0) rotate(-135deg);
   transition-delay: 0.25s;
}

.article-card-wrapper:hover .article-spike-left-top {
   transform: translateX(0) rotate(90deg);
   transition-delay: 0.1s;
}

.article-card-wrapper:hover .article-spike-left-bottom {
   transform: translateX(0) rotate(90deg);
   transition-delay: 0.3s;
}

.article-card-wrapper:hover .article-spike-right-top {
   transform: translateX(0) rotate(-90deg);
   transition-delay: 0.2s;
}

.article-card-wrapper:hover .article-spike-right-bottom {
   transform: translateX(0) rotate(-90deg);
   transition-delay: 0.35s;
}


.article-image-wrapper {
   position: relative;
   width: 100%;
   height: 220px;
   overflow: hidden;
   background-color: #111111;
   border-radius: 16px 16px 0 0;
}


.article-image-wrapper img {
   width: 100%;
   height: 100%;
   object-fit: cover;
   transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}


.article-card:hover .article-image-wrapper img {
   transform: scale(1.15);
}


.article-image-overlay {
   position: absolute;
   inset: 0;
   background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0.85) 100%);
   opacity: 0.5;
   pointer-events: none;
   transition: opacity 0.4s ease;
}


.article-card:hover .article-image-overlay {
   opacity: 0.8;
}


.article-badge-overlay {
    font-family: 'Roboto', sans-serif;
   position: absolute;
   top: 1rem;
   right: 1rem;
   z-index: 10;
}


.article-badge {
   background-color: rgba(127,29,29,0.9);
   color: #ffffff;
   padding: 0.4rem 0.9rem;
   font-size: 0.7rem;
   text-transform: uppercase;
   letter-spacing: 1px;
   font-weight: 700;
   border-radius: 5px;
   border: 1px solid rgba(255,255,255,0.2);
   backdrop-filter: blur(10px);
   box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}


.article-content {
   padding: 1.5rem;
   flex: 1;
   display: flex;
   flex-direction: column;
   position: relative;
   z-index: 1;
}


.article-title {
   font-family: 'Roboto', sans-serif;
   color: #ffffff;
   font-size: 1.15rem;
   font-weight: 700;
   text-transform: uppercase;
   letter-spacing: 1px;
   margin: 0 0 1rem 0;
   line-height: 1.3;
   display: -webkit-box;
   -webkit-line-clamp: 2;
   -webkit-box-orient: vertical;
   overflow: hidden;
   transition: color 0.3s ease;
}

.article-card:hover .article-title {
   color: #ffeeee;
}


.article-meta {
   display: flex;
   flex-wrap: wrap;
   gap: 1rem;
   color: rgba(255,255,255,0.6);
   font-size: 0.8rem;
   margin-bottom: 1rem;
   padding-bottom: 1rem;
   border-bottom: 1px solid rgba(255,255,255,0.05);
}


.article-meta-item {
   display: flex;
   align-items: center;
   gap: 0.5rem;
   color: rgba(255,255,255,0.7);
   transition: color 0.3s ease;
}


.article-card:hover .article-meta-item {
   color: rgba(255,255,255,0.9);
}


.article-meta-item svg {
   width: 14px;
   height: 14px;
   fill: currentColor;
   opacity: 0.8;
}


.article-hover-info {
   position: absolute;
   bottom: 0;
   left: 0;
   right: 0;
   background: linear-gradient(180deg, transparent 0%, rgba(11,11,11,0.95) 20%, rgba(11,11,11,1) 100%);
   padding: 1.5rem;
   transform: translateY(100%);
   transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
   z-index: 3;
   backdrop-filter: blur(20px);
}


.article-card:hover .article-hover-info {
   transform: translateY(0);
}

.article-resume {
   color: rgba(255,255,255,0.9);
   font-weight: 400;
   margin-bottom: 1.25rem;
   font-size: 0.9rem;
   line-height: 1.7;
   display: -webkit-box;
   -webkit-line-clamp: 3;
   -webkit-box-orient: vertical;
   overflow: hidden;
}


.article-info-grid {
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
}



@media (max-width: 520px) {
   .article-info-grid {
       grid-template-columns: 1fr;
   }
}


.article-info-item {
   padding: 0.7rem;
   background: rgba(255,255,255,0.03);
   border-radius: 8px;
   border-left: 3px solid #7f1d1d;
   transition: all 0.3s ease;
}


.article-info-item:hover {
   background: rgba(255,255,255,0.06);
   border-left-color: #991b1b;
   transform: translateX(4px);
}


.article-info-label {
   font-size: 0.65rem;
   text-transform: uppercase;
   letter-spacing: 0.8px;
   font-weight: 700;
   color: #7f1d1d;
   margin-bottom: 0.3rem;
}


.article-info-value {
   color: rgba(255,255,255,0.85);
   font-size: 0.8rem;
   white-space: nowrap;
   overflow: hidden;
   text-overflow: ellipsis;
}


.article-hover-footer {
   display: flex;
   gap: 0.75rem;
   align-items: center;
}


.article-link {
   display: inline-flex;
   align-items: center;
   gap: 0.5rem;
   background: rgba(255,255,255,0.08);
   color: #ffffff;
   padding: 0.7rem 1.5rem;
   font-size: 0.8rem;
   text-transform: uppercase;
   letter-spacing: 1px;
   font-weight: 700;
   text-decoration: none;
   border-radius: 8px;
   border: 1px solid rgba(255,255,255,0.1);
   transition: all 0.3s ease;
   flex: 1;
   justify-content: center;
}


.article-link:hover {
   background: #ffffff;
   color: #000000;
   border-color: #ffffff;
   transform: translateY(-2px);
   box-shadow: 0 4px 12px rgba(255,255,255,0.2);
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


.article-read-more {
   display: inline-flex;
   align-items: center;
   gap: 0.4rem;
   color: rgba(255,255,255,0.6);
   font-size: 0.75rem;
   text-transform: uppercase;
   letter-spacing: 0.8px;
   font-weight: 600;
   text-decoration: none;
   transition: color 0.3s ease;
}


.article-read-more:hover {
   color: #7f1d1d;
}


.article-read-more svg {
   width: 12px;
   height: 12px;
   stroke: currentColor;
   fill: none;
   stroke-width: 2;
}
.article-card:hover .article-badge-overlay {
    opacity: 0;
    transform: translateY(-8px);
    pointer-events: none;
}

</style>


<div class="article-card-wrapper">
   <div class="article-spike article-spike-top-left"></div>
   <div class="article-spike article-spike-top-right"></div>
   <div class="article-spike article-spike-bottom-left"></div>
   <div class="article-spike article-spike-bottom-right"></div>
   <div class="article-spike article-spike-left-top"></div>
   <div class="article-spike article-spike-left-bottom"></div>
   <div class="article-spike article-spike-right-top"></div>
   <div class="article-spike article-spike-right-bottom"></div>
   <article class="article-card">
   <div class="article-image-wrapper">
       @if($imageIndex && $imageIndex <= 15)
           <h1 style="color: red;">{{$imageIndex}}</h1>
           <img src="{{ asset('images/article' . $imageIndex . '.png') }}" alt="{{ $article->titre }}">
       @elseif($article->image)
           <img
                   src="{{ Str::startsWith($article->image, ['http://', 'https://']) ? $article->image : asset($article->image) }}"
                   alt="{{ $article->titre }}"
           >
       @else
           <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%); display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,0.3); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 2px;">
               Pas d'image
           </div>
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


       <div class="article-hover-info">
           <p class="article-resume">{{ $article->resume }}</p>


           <div class="article-info-grid">
               <div class="article-info-item">
                   <div class="article-info-label">Rythme</div>
                   <div class="article-info-value">
                   <a href="{{ route('articles.index', ['rythme_id' => $article->rythme->id]) }}">
                       {{ $article->rythme->texte ?? 'N/A' }}
                   </a>
                   </div>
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


           <div class="article-hover-footer">
               <a href="/articles/{{ $article->id }}" class="article-link">
                   Voir l'article
                   <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                   </svg>
               </a>
           </div>
       </div>
   </div>
   </article>
</div>
