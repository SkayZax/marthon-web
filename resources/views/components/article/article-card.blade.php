@props(['article'])


<article class="bg-gray-900 border border-white border-opacity-20 mb-8 transition-all duration-300 hover:border-opacity-40 hover:shadow-xl hover:shadow-red-900/20 overflow-hidden">
   <div class="p-8">
       <div class="flex items-start justify-between mb-6">
           <h2 class="text-white text-3xl font-bold uppercase tracking-wider mb-0 flex-1 pr-4">
               {{ $article->titre }}
           </h2>
           @if($article->en_ligne)
               <span class="bg-red-900 text-white px-4 py-2 text-xs uppercase tracking-wider font-bold whitespace-nowrap border border-red-900">
                   En ligne
               </span>
           @endif
       </div>


       <div class="flex flex-wrap items-center gap-4 text-white text-sm mb-6 pb-4 border-b border-white border-opacity-20">
           <span class="flex items-center gap-2 opacity-80">
               <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                   <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
               </svg>
               {{ $article->created_at->format('d/m/Y') }}
           </span>
           <span class="flex items-center gap-2 opacity-80">
               <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                   <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                   <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
               </svg>
               {{ $article->nb_vues }} vues
           </span>
           <span class="flex items-center gap-2 opacity-80">
               <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                   <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
               </svg>
               {{ $article->user->name ?? 'User '.$article->user_id }}
           </span>
       </div>


       <div class="grid md:grid-cols-3 gap-6 mb-6">
           @if($article->image)
               <div class="md:col-span-1">
                   <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}" class="w-full h-64 object-cover border border-white border-opacity-20">
               </div>
           @endif


           <div class="{{ $article->image ? 'md:col-span-2' : 'md:col-span-3' }}">
               <p class="text-white font-semibold mb-4 text-lg leading-relaxed opacity-90">
                   {{ $article->resume }}
               </p>


               <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
                   <div class="border-l-4 border-red-900 pl-4 py-3 bg-white bg-opacity-5">
                       <div class="text-xs uppercase tracking-wider font-bold text-red-900 mb-1">Rythme</div>
                       <div class="text-white text-sm opacity-90">{{ $article->rythme->nom ?? 'N/A' }}</div>
                   </div>
                   <div class="border-l-4 border-red-900 pl-4 py-3 bg-white bg-opacity-5">
                       <div class="text-xs uppercase tracking-wider font-bold text-red-900 mb-1">Accessibilité</div>
                       <div class="text-white text-sm opacity-90">{{ $article->accessibilite->nom ?? 'N/A' }}</div>
                   </div>
                   <div class="border-l-4 border-red-900 pl-4 py-3 bg-white bg-opacity-5">
                       <div class="text-xs uppercase tracking-wider font-bold text-red-900 mb-1">Conclusion</div>
                       <div class="text-white text-sm opacity-90">{{ $article->conclusion->nom ?? 'N/A' }}</div>
                   </div>
               </div>
           </div>
       </div>


       <details class="mb-6 group">
           <summary class="text-white text-sm uppercase tracking-wider cursor-pointer hover:text-red-900 transition-colors duration-300 font-bold py-3 border-t border-b border-white border-opacity-20 flex items-center justify-between">
               <span>Lire le contenu</span>
               <svg class="w-5 h-5 transform transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
               </svg>
           </summary>
           <div class="mt-4 pt-4 border-t border-white border-opacity-20">
               <p class="text-white leading-relaxed opacity-80">{{$article->texte}}</p>
           </div>
       </details>


       <div class="flex justify-end pt-4 border-t border-white border-opacity-20">
           <a href="/articles/{{ $article->id }}" class="inline-flex items-center gap-2 bg-transparent border-2 border-white text-white px-8 py-3 text-sm uppercase tracking-wider font-semibold transition-all duration-300 hover:bg-white hover:text-black hover:border-red-900">
               Voir l'article
               <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
               </svg>
           </a>
       </div>
   </div>
</article>


