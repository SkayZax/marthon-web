@props(['article'])

<article style="border: 1px solid; padding: 1em; margin-bottom: 1em;">
    <h2>{{ $article->titre }}</h2>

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


        <p><a href="/articles/{{ $article->id }}"> Voir l'article</a></p>
</article>