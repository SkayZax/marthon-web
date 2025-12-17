@props(['article'])


<style>
/* Modern, minimalist refresh — preserves original structure */
.article-card {
   background-color: #0b0b0b;
   border-radius: 12px;
   border: 1px solid rgba(255,255,255,0.04);
   margin-bottom: 1.25rem;
   transition: transform 220ms ease, box-shadow 220ms ease, border-color 220ms ease;
   overflow: hidden;
   position: relative;
   display: flex;
   flex-direction: column;
   height: 100%;
   box-shadow: 0 6px 24px rgba(8,8,8,0.55);
}

.article-card:hover {
   transform: translateY(-6px);
   box-shadow: 0 18px 48px rgba(6,6,6,0.72);
   border-color: rgba(255,255,255,0.08);
}

.article-card::after {
   content: '';
   position: absolute;
   top: 0; left: 0; right: 0; bottom: 0;
   background: linear-gradient(180deg, rgba(127,29,29,0) 0%, rgba(127,29,29,0.03) 100%);
   opacity: 1;
   pointer-events: none;
}

.article-image-wrapper {
   position: relative;
   width: 100%;
   height: 200px;
   overflow: hidden;
   background-color: #111111;
   border-radius: 12px 12px 0 0;
}

.article-image-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: transform 420ms cubic-bezier(0.2,0.8,0.2,1); }
.article-card:hover .article-image-wrapper img { transform: scale(1.04); }

.article-image-overlay { position: absolute; inset: 0; background: linear-gradient(180deg, transparent 0%, rgba(6,6,6,0.7) 100%); opacity: 0.6; pointer-events: none; }

.article-badge-overlay { position: absolute; top: 0.9rem; right: 0.9rem; z-index: 10; }
.article-badge { background-color: rgba(127,29,29,0.12); color: #ffeeee; padding: 0.28rem 0.6rem; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.6px; font-weight: 700; border-radius: 999px; border: 1px solid rgba(127,29,29,0.18); }

.article-content { padding: 1.25rem; flex: 1; display: flex; flex-direction: column; }
.article-title { color: #ffffff; font-size: 1.05rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; margin: 0 0 0.75rem 0; line-height: 1.18; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

.article-meta { display:flex; flex-wrap:wrap; gap: 0.9rem; color: #bfbfbf; font-size: 0.82rem; margin-bottom: 0.9rem; padding-bottom: 0.7rem; border-bottom: 1px solid rgba(255,255,255,0.03); }
.article-meta-item { display:flex; align-items:center; gap:0.45rem; color:#9f9f9f; }
.article-meta-item svg { width: 13px; height: 13px; opacity: 0.85; }

.article-resume { color: #e8e8e8; font-weight: 500; margin-bottom: 0.75rem; font-size: 0.98rem; line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; flex: 1; }

.article-info-grid { display:grid; grid-template-columns: repeat(3,1fr); gap: 0.5rem; margin-bottom: 0.9rem; }
@media (max-width: 520px) { .article-info-grid { grid-template-columns: 1fr; } }

.article-info-item { padding: 0.6rem; background: rgba(255,255,255,0.02); border-radius: 6px; transition: background 160ms ease, transform 160ms ease; }
.article-info-item:hover { background: rgba(255,255,255,0.04); transform: translateY(-2px); }
.article-info-label { font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.6px; font-weight: 700; color: rgba(127,29,29,0.95); margin-bottom: 0.25rem; }
.article-info-value { color: #dcdcdc; font-size: 0.86rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

.article-details { margin-bottom: 0.8rem; }
.article-details summary { color: #d0d0d0; font-size: 0.84rem; text-transform: uppercase; letter-spacing: 0.7px; cursor: pointer; font-weight: 700; padding: 0.5rem 0; border-top: 1px solid rgba(255,255,255,0.03); border-bottom: 1px solid rgba(255,255,255,0.03); display:flex; align-items:center; justify-content:space-between; }
.article-details summary svg { width: 16px; height: 16px; transition: transform 160ms ease; }
.article-details[open] summary svg { transform: rotate(180deg); }
.article-details-content { margin-top: 0.6rem; padding-top: 0.6rem; border-top: 1px solid rgba(255,255,255,0.03); }
.article-details-text { color: #d9d9d9; line-height: 1.7; font-size: 0.88rem; }

.article-footer { margin-top: auto; padding-top: 0.9rem; border-top: 1px solid rgba(255,255,255,0.03); }
.article-link { display:inline-flex; align-items:center; gap:0.5rem; background: transparent; color: #f5f5f5; padding: 0.55rem 1rem; font-size: 0.86rem; text-transform: uppercase; letter-spacing: 0.8px; font-weight: 700; text-decoration:none; border-radius:8px; border:1px solid rgba(255,255,255,0.04); transition: background 160ms ease, transform 160ms ease; width:100%; justify-content:center; }
.article-link:hover { background: rgba(255,255,255,0.06); transform: translateY(-2px); }
.article-link svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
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
</article>
