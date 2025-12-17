@props(['article'])


<article class="bg-white border border-black p-6 mb-6 transition-all duration-300 hover:shadow-lg">
   <h2 class="text-black text-2xl font-bold uppercase tracking-wide mb-4">{{ $article->titre }}</h2>


   <div class="text-black text-sm opacity-70 mb-4 flex flex-wrap gap-3">
       <span>{{ $article->created_at->format('d/m/Y') }}</span>
       <span>—</span>
       <span>{{ $article->nb_vues }} vues</span>
       <span>—</span>
       <span class="{{ $article->en_ligne ? 'text-red-900' : 'opacity-50' }}">
           {{ $article->en_ligne ? 'en ligne' : 'pas en ligne' }}
       </span>
       <span>—</span>
       <span>{{ $article->user->name ?? 'User '.$article->user_id }}</span>
   </div>


   @if($article->image)
       <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}" class="block my-4 max-w-xs border border-black">
   @endif


   <p class="text-black font-semibold mb-4 text-lg">{{ $article->resume }}</p>


   <ul class="list-none mb-4 space-y-2">
       <li class="text-black text-sm border-l-2 border-red-900 pl-3">
           <span class="font-semibold uppercase tracking-wide">Rythme :</span> {{ $article->rythme->nom ?? 'N/A' }}
       </li>
       <li class="text-black text-sm border-l-2 border-red-900 pl-3">
           <span class="font-semibold uppercase tracking-wide">Accessibilité :</span> {{ $article->accessibilite->nom ?? 'N/A' }}
       </li>
       <li class="text-black text-sm border-l-2 border-red-900 pl-3">
           <span class="font-semibold uppercase tracking-wide">Conclusion :</span> {{ $article->conclusion->nom ?? 'N/A' }}
       </li>
   </ul>


   <details class="mb-4">
       <summary class="text-black text-sm uppercase tracking-wide cursor-pointer hover:opacity-60 transition-opacity duration-300 font-semibold">
           Lire le contenu
       </summary>
       <p class="text-black mt-3 leading-relaxed opacity-90">{{$article->texte}}</p>
   </details>


   <p class="mt-4">
       <a href="/articles/{{ $article->id }}" class="inline-block bg-transparent border border-black text-black px-5 py-2 text-sm uppercase tracking-wide font-normal transition-all duration-300 hover:bg-black hover:text-white">
           Voir l'article
       </a>
   </p>
</article>
