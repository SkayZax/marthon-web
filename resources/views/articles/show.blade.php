@extends('layout.app')

@section('contenu')
    <article>
        <h1>{{ $article->titre }}</h1>

        <p>
            <strong>Résumé :</strong><br>
            {{ $article->resume }}
        </p>

        <p>
            <strong>Auteur :</strong>
            {{ $article->editeur->name ?? ('User ' . $article->user_id) }}
        </p>

        <p>
            <strong>Date :</strong> {{ $article->created_at?->format('d/m/Y H:i') }}<br>
            <strong>Vues :</strong> {{ $article->nb_vues }}<br>
            <strong>Statut :</strong> {{ $article->en_ligne ? 'en ligne' : 'hors ligne' }}
        </p>

        @if($article->image)
            <p><strong>Photo :</strong></p>
            <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}">
        @endif

        @if($article->media)
            <p>
                <strong>Média :</strong>
                <a href="{{ $article->media }}">{{ $article->media }}</a>
            </p>
        @endif
        @if(!empty($article->media))
            <audio controls preload="metadata" style="width: 100%;">
                <source src="{{ $article->media }}" type="audio/mpeg">
                Votre navigateur ne supporte pas l’audio HTML5.
            </audio>
        @endif


        <h2>Caractéristiques</h2>
        <ul>
            <li>Rythme : {{ $article->rythme->texte ?? 'N/A' }}</li>
            <li>Accessibilité : {{ $article->accessibilite->texte ?? 'N/A' }}</li>
            <li>Conclusion : {{ $article->conclusion->texte ?? 'N/A' }}</li>
        </ul>

        <h2>Contenu</h2>
        <p>{{ $article->texte }}</p>

        <h2>Likes</h2>
        <p>
            Likes positifs : {{ $likesPositifs }}<br>
            Likes négatifs : {{ $likesNegatifs }}<br>
            Total : {{ $likesPositifs + $likesNegatifs }}
        </p>

        <h2>Commentaires</h2>

        @if($article->avis->isEmpty())
            <p>Aucun commentaire pour le moment.</p>
        @else
            <ul>
                @foreach($article->avis as $avis)
                    <li>
                        <p>
                            <strong>{{ $avis->user->name ?? ('User ' . $avis->user_id) }}</strong>
                            — {{ $avis->created_at?->format('d/m/Y H:i') }}
                        </p>
                        <p>{{ $avis->contenu }}</p>
                    </li>
                @endforeach
            </ul>
        @endif

        <p>
            <a href="{{ route('accueil') }}">Retour à l'accueil</a>
        </p>
    </article>
@endsection