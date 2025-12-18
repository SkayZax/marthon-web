@extends('layout.app')

@section('title', 'Mon profil')

@section('contenu')

<div class="profile-page">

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

    <section class="user-info">
        <h2 class="user-name-profil">@ {{ $user->name }}</h2>

        <a class="btn btn-edit" href="{{ route('profile.edit') }}">
            Modifier mon profil
        </a>
    </section>

    <section class="suivis">
        <h3 class="section-title">Mes suivis</h3>
        <div class="section-divider"></div>
        <div class="section-list">
        @forelse($suivis as $suivi)
            <div class="item">{{ $suivi->name }}</div>
        @empty
            <p class="empty">Aucun suivi</p>
        @endforelse
        </div>
    </section>

    <section class="drafts">
        <h3 class="section-title">Articles en cours de rédaction</h3>
        <div class="section-divider"></div>
        <div class="section-list">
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
            <p class="empty">Aucun article en cours</p>
        @endforelse
        </div>
    </section>

    <section class="liked">
        <h3 class="section-title">Articles aimés</h3>
        <div class="section-divider"></div>
        <div class="section-list">
        @forelse($articlesLikes as $article)
            <x-article.article-card :article="$article" :imageIndex="min($loop->iteration, 15)" />
        @empty
            <p class="empty">Aucun article aimé</p>
        @endforelse
        </div>
    </section>

</div>

<style>
    @font-face {
    font-family: 'Zaza';
    src: url('{{ asset("fonts/ZazaZipGongh-Regular.ttf") }}') format('truetype');
    font-weight: normal;
    font-style: normal;
}
.profile-page {
    width: 85%;
    max-width: 900px;
    margin: 60px auto;
    padding: 28px;
    background-image: url('{{ asset("images/Grunge Overlay 32.jpg") }}');
    background-color: var(--black);
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center center;
    color: var(--white);
    border: none;
    outline: none;
    border-radius: 10px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.6);
    font-family: 'Roboto', sans-serif;
}
.profile-title {
    font-size: 3.5rem;
    margin-bottom: 1rem;
    color: var(--white);
    text-align: center;
    font-family: "zaza";
} 
.user-info {
    text-align: center;
    margin-bottom: 18px;
} 
.user-name,
.user-name-profil {
    font-size: 2.2rem;
    font-weight: 700;
    margin: 0.25rem 0 0.75rem;
    color: var(--white);
} 
.section-title {
    font-size: 1.5rem;
    color: var(--red);
    margin-bottom: .5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-align: center;
    font-family: "zaza";
} 
.user-info p,
.section-list .item {
    margin: .5rem 0;
    color: var(--white);
} 
.btn {
    display: inline-block;
    padding: 8px 16px;
    border: 1px solid var(--white);
    background: transparent;
    color: var(--white);
    text-decoration: none;
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 1px;
    border-radius: 4px;
    transition: all .2s;
    margin: 0 auto;
} 
.btn:hover {
    background: var(--red);
    color: var(--white);
    border-color: var(--red);
} 
.section-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 8px;
    align-items: center;
} 
.section-list .item {
    width: 100%;
    max-width: 620px;
    text-align: center;
}

.articles-divider {
    width: 100px;
    height: 4px;
    background: linear-gradient(90deg, #7f1d1d, transparent);
    margin: 16px auto 24px;
    border-radius: 2px;
    box-shadow: 0 0 20px rgba(127, 29, 29, 0.5);
    display: block;
}


.suivis .section-list,
.liked .section-list {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-top: 12px;
    align-items: start;
}

.suivis .section-list .item,
.liked .section-list .item {
    background: rgba(255,255,255,0.03);
    padding: 12px 14px;
    border-radius: 6px;
    text-align: center;
    width: 100%;
}

.suivis .section-list .item:only-child,
.liked .section-list .item:only-child {
    grid-column: 1 / -1;
    justify-self: center;
    max-width: 60%;
}

@media (max-width: 900px) {
    .suivis .section-list,
    .liked .section-list {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .suivis .section-list,
    .liked .section-list {
        grid-template-columns: 1fr;
    }
}
.small {
    font-size: .9rem;
    color: rgba(255,255,255,.85);
}
.section-divider {
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, var(--white), transparent);
    margin: 8px auto 12px;
    border-radius: 2px;
}
.empty {
    color: rgba(255,255,255,.6);
    font-style: italic;
} 


@media (max-width:600px) {
    .profile-page {
        padding: 16px;
        margin: 20px;
    }
    .profile-title {
        font-size: 1.4rem;
    }
}
</style>



@endsection
