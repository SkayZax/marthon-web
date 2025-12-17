@props(['article'])

<article style="border: 1px solid; padding: 1em; margin-bottom: 1em;">
    <h2>{{ $article->titre }}</h2>

    <small>
        {{ $article->created_at->format('d/m/Y') }} — {{ $article->nb_vues }} vues —
        {{ $article->en_ligne ? 'en ligne ' : 'pas en ligne ' }} —
        {{ $article->user->name ?? 'User '.$article->user_id }}
    </small>


</article>