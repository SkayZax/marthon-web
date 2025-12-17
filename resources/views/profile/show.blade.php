@extends('layout.app')

@section('contenu')

    <h1>Mon profil</h1>

    {{-- Infos utilisateur --}}
    <section>
        <h2>{{ $user->name }}</h2>
        <p>Email : {{ $user->email }}</p>

        <a href="{{ route('profile.edit') }}">
            Modifier mon profil
        </a>
    </section>

    {{-- Suivis --}}
    <section>
        <h3>Mes suivis</h3>
        @forelse($suivis as $suivi)
            <div>{{ $suivi->name }}</div>
        @empty
            <p>Aucun suivi</p>
        @endforelse
    </section>

    {{-- Articles en cours de rédaction --}}
    <section>
        <h3>Articles en cours de rédaction</h3>
        @forelse($articlesEnCours as $article)
            <div>
                <strong>{{ $article->titre }}</strong>
                <small>(brouillon)</small>
            </div>
        @empty
            <p>Aucun article en cours</p>
        @endforelse
    </section>

    {{-- Articles aimés --}}
    <section>
        <h3>Articles aimés</h3>
        @forelse($articlesLikes as $article)
            <div>{{ $article->titre }}</div>
        @empty
            <p>Aucun article aimé</p>
        @endforelse
    </section>

@endsection
