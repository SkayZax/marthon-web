@extends('layout.app')

@section('title', 'Mon profil')

@section('contenu')

    <h1>Mon profil</h1>

    {{-- Infos utilisateur --}}
    <section>
        @php
            use Illuminate\Support\Facades\Auth;

            $avatarUrl = (Auth::user()->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists(Auth::user()->avatar))
                ? asset('storage/' . Auth::user()->avatar)
                : asset('images/no-profile-picture.png');
        @endphp

        <section>
            <h2>Avatar</h2>
            <img src="{{ $avatarUrl }}"
                 alt="Avatar de {{ $user->name }}"
                 style="width:100px; height:100px; border-radius:50%; object-fit:cover; border:2px solid #161616;">
        </section>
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
            <div style="margin-bottom: 10px;">
                <strong>{{ $article->titre }}</strong>
                <small>
                    ({{ $article->en_ligne ? 'en ligne' : 'brouillon' }})
                </small>

                <form action="{{ route('articles.toggle', $article->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PUT')
                    <x-bouton
                            type="submit"
                            :variant="$article->en_ligne ? 'secondary' : 'primary'"
                    >
                        {{ $article->en_ligne ? 'Désactiver' : 'Mettre en ligne' }}
                    </x-bouton>
                </form>

                <a href="{{ route('articles.edit', $article->id) }}">
                    <x-bouton variant="secondary">
                        Modifier
                    </x-bouton>
                </a>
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
