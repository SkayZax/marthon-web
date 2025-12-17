@props(['article'])

<article style="border: 1px solid #e6e9ee;
    background: #fff;
    padding: 1rem;
    margin-bottom: 1rem;
    border-radius: 10px;">
    <h2>{{ $article->titre }}</h2>

    <small style="color:red; font-size:0.9rem;">
        {{ $article->created_at->format('d/m/Y') }} — {{ $article->nb_vues }} vues —
        {{ $article->en_ligne ? 'en ligne ' : 'pas en ligne ' }} —
        {{ $article->user->name ?? 'User '.$article->user_id }}
    </small>

    @if($article->image)
        <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}" style="display:block; margin: 10px 0; max-width: 200px;">
    @endif

    <p><strong>{{ $article->resume }}</strong></p>

    <ul>
        <li>Rythme : {{ $article->rythme->nom ?? 'N/A' }}</li>
        <li>Accessibilité : {{ $article->accessibilite->nom ?? 'N/A' }}</li>
        <li>Conclusion : {{ $article->conclusion->nom ?? 'N/A' }}</li>
    </ul>

    <details>
        <summary>Lire le contenu</summary>
        <p>{{$article->texte}}</p>
    </details>


        <p><a href="/articles/{{ $article->id }}"> Voir l'article</a></p>
</article>