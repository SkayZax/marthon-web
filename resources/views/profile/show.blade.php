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

        <section class="profile-header">
            <h2 class="profile-heading">Profil</h2>
            <img src="{{ $avatarUrl }}"
                 alt="Avatar de {{ $user->name }}"
                 class="avatar">
        </section>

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
                <a href="{{ route('home', $suivi->id) }}">
                    <div class="item">{{ $suivi->name }}</div>
                </a>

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
            <div class="draft-card-wrap">
                <x-article.article-card :article="$article" :imageIndex="min($loop->iteration, 15)" />

                <div class="draft-card-actions">
                    <form action="{{ route('articles.toggle', $article->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn {{ $article->en_ligne ? 'btn-secondary' : 'btn-primary' }}">
                            {{ $article->en_ligne ? 'Désactiver' : 'Mettre en ligne' }}
                        </button>
                    </form>

                    <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-secondary">
                        Modifier
                    </a>

                    <a href="{{ route('articles.show', $article->id) }}" class="btn btn-secondary">Voir</a>
                </div>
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
        <section class="Mes Articles en lignes">
            <h3 class="section-title">Mes articles</h3>
            <div class="section-divider"></div>
            <div class="section-list">
                @forelse( $articlesPublies as  $article)
                    <x-article.article-card :article="$article" :imageIndex="min($loop->iteration, 15)" />
                @empty
                    <p class="empty">Aucun article créé</p>
                @endforelse
            </div>
        </section>


    <svg class="page-scribble page-scribble-top" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2000 12" preserveAspectRatio="none">
        <path d="M0,6 C15,0 30,12 45,2 C60,10 75,1 90,11 C105,0 120,12 135,3 C150,9 165,1 180,10 C195,2 210,11 225,0 C240,12 255,1 270,10 C285,3 300,9 315,1 C330,11 345,2 360,10 C375,0 390,12 405,3 C420,9 435,1 450,11 C465,0 480,12 495,2 C510,10 525,1 540,11 C555,0 570,12 585,3 C600,9 615,1 630,10 C645,2 660,11 675,0 C690,12 705,1 720,10 C735,3 750,9 765,1 C780,11 795,2 810,10 C825,0 840,12 855,3 C870,9 885,1 900,11 C915,0 930,12 945,2 C960,10 975,1 990,11 C1005,0 1020,12 1035,3 C1050,9 1065,1 1080,10 C1095,2 1110,11 1125,0 C1140,12 1155,1 1170,10 C1185,3 1200,9 1215,1 C1230,11 1245,2 1260,10 C1275,0 1290,12 1305,3 C1320,9 1335,1 1350,11 C1365,0 1380,12 1395,2 C1410,10 1425,1 1440,11 C1455,0 1470,12 1485,3 C1500,9 1515,1 1530,10 C1545,2 1560,11 1575,0 C1590,12 1605,1 1620,10 C1635,3 1650,9 1665,1 C1680,11 1695,2 1710,10 C1725,0 1740,12 1755,3 C1770,9 1785,1 1800,11 C1815,0 1830,12 1845,2 C1860,10 1875,1 1890,11 C1905,0 1920,12 1935,3 C1950,9 1965,1 1980,10 L2000,6"
              stroke="var(--white)"
              stroke-width="3"
              fill="none"
              stroke-linecap="round"
              stroke-linejoin="round"
              vector-effect="non-scaling-stroke"/>
    </svg>

    <svg class="page-scribble page-scribble-bottom" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2000 12" preserveAspectRatio="none">
        <path d="M0,6 C15,0 30,12 45,2 C60,10 75,1 90,11 C105,0 120,12 135,3 C150,9 165,1 180,10 C195,2 210,11 225,0 C240,12 255,1 270,10 C285,3 300,9 315,1 C330,11 345,2 360,10 C375,0 390,12 405,3 C420,9 435,1 450,11 C465,0 480,12 495,2 C510,10 525,1 540,11 C555,0 570,12 585,3 C600,9 615,1 630,10 C645,2 660,11 675,0 C690,12 705,1 720,10 C735,3 750,9 765,1 C780,11 795,2 810,10 C825,0 840,12 855,3 C870,9 885,1 900,11 C915,0 930,12 945,2 C960,10 975,1 990,11 C1005,0 1020,12 1035,3 C1050,9 1065,1 1080,10 C1095,2 1110,11 1125,0 C1140,12 1155,1 1170,10 C1185,3 1200,9 1215,1 C1230,11 1245,2 1260,10 C1275,0 1290,12 1305,3 C1320,9 1335,1 1350,11 C1365,0 1380,12 1395,2 C1410,10 1425,1 1440,11 C1455,0 1470,12 1485,3 C1500,9 1515,1 1530,10 C1545,2 1560,11 1575,0 C1590,12 1605,1 1620,10 C1635,3 1650,9 1665,1 C1680,11 1695,2 1710,10 C1725,0 1740,12 1755,3 C1770,9 1785,1 1800,11 C1815,0 1830,12 1845,2 C1860,10 1875,1 1890,11 C1905,0 1920,12 1935,3 C1950,9 1965,1 1980,10 L2000,6"
              stroke="var(--white)"
              stroke-width="3"
              fill="none"
              stroke-linecap="round"
              stroke-linejoin="round"
              vector-effect="non-scaling-stroke"/>
    </svg>
</div>

<style>
    @font-face {
    font-family: 'Zaza';
    src: url('{{ asset("fonts/ZazaZipGongh-Regular.ttf") }}') format('truetype');
    font-weight: normal;
    font-style: normal;
}

body {
    background-color: var(--black);
    color: var(--white);
    margin: 0;
    padding: 0;
    font-family: 'Roboto', sans-serif;
    background-image: url('{{ asset("images/Grunge Overlay 32.jpg") }}');
}
.profile-page {
    position: relative;
    width: 85%;
    max-width: 900px;
    margin: 60px auto;
    padding: 28px;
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

.page-scribble {
    position: absolute;
    left: 0;
    width: 100%;
    height: 8px;
    display: block;
    z-index: 10;
    overflow: visible;
    pointer-events: none;
}

.page-scribble-top { top: -6px; transform: rotate(180deg); }
.page-scribble-bottom { bottom: 0; }
.profile-page .profile-title {
    font-size: 3.5rem;
    margin-bottom: 1rem;
    color: var(--white);
    text-align: center;
    font-family: "zaza";
}
.profile-page .profile-header {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}
.profile-page .profile-heading {
    font-family: 'Zaza', sans-serif;
    font-size: 3.5rem;
    color: var(--white);
    margin: 0;
    text-align: center;
}
.profile-page .avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--black);
}
.profile-page .user-info {
    text-align: center;
    margin-bottom: 18px;
} 
.profile-page .user-name,
.profile-page .user-name-profil {
    font-size: 2.2rem;
    font-weight: 700;
    margin: 0.25rem 0 0.75rem;
    color: var(--white);
} 
.profile-page .section-title {
    font-size: 1.5rem;
    color: var(--red);
    margin-bottom: .5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-align: center;
    font-family: "zaza";
} 
.profile-page .user-info p,
.profile-page .section-list .item {
    margin: .5rem 0;
    color: var(--white);
} 
.profile-page .btn {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 0;
    background-color: var(--white);
    color: var(--black);
    border: none;
    text-decoration: none;
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 1px;
    cursor: pointer;
    position: relative;
    clip-path: polygon(
        0% 12%, 2% 0%, 5% 8%, 8% 3%, 12% 0%, 15% 10%, 18% 2%, 22% 0%, 25% 8%, 28% 5%,
        32% 0%, 35% 12%, 38% 3%, 42% 0%, 45% 10%, 48% 5%, 52% 0%, 55% 8%, 58% 3%,
        62% 0%, 65% 12%, 68% 5%, 72% 0%, 75% 10%, 78% 2%, 82% 0%, 85% 8%, 88% 5%,
        92% 0%, 95% 12%, 98% 3%, 100% 0%, 100% 100%, 98% 97%, 95% 100%, 92% 92%, 88% 100%,
        85% 95%, 82% 100%, 78% 90%, 75% 100%, 72% 95%, 68% 100%, 65% 88%, 62% 100%, 58% 92%,
        55% 100%, 52% 90%, 48% 100%, 45% 95%, 42% 100%, 38% 88%, 35% 100%, 32% 92%, 28% 100%,
        25% 90%, 22% 100%, 18% 95%, 15% 100%, 12% 88%, 8% 100%, 5% 92%, 2% 100%, 0% 95%
    );
    transition: background 0.18s ease, color 0.12s ease, transform 0.12s ease;
}
.profile-page .btn:hover {
    background-color: var(--red);
    color: var(--white);
}

/* button variants */
.profile-page .btn.btn-primary {
    background-color: var(--white);
    color: var(--black);
}

.profile-page .btn.btn-secondary {
    background-color: transparent;
    color: var(--white);
    border: 1px solid rgba(255,255,255,0.06);
}

.profile-page .btn.btn-secondary:hover {
    background-color: var(--red);
    color: var(--white);
}

/* small spacing between inline buttons */
.profile-page .section-list .item .btn { margin-right: 8px; }
.profile-page .section-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 12px;
    align-items: stretch;
} 
.profile-page .section-list .item {
    width: 100%;
    max-width: 620px;
    text-align: center;
}

/* Draft item full display (legacy) */
.profile-page .drafts .section-list .draft-item {
    background: rgba(255,255,255,0.03);
    padding: 14px 16px;
    border-radius: 8px;
    max-width: 760px;
    margin: 0 auto;
    text-align: left;
    box-sizing: border-box;
}

/* New: use article card for drafts and add actions row */
.profile-page .draft-card-wrap {
    max-width: 760px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 8px;
    align-items: stretch;
}

.profile-page .draft-card-actions {
    display: flex;
    gap: 8px;
    justify-content: flex-end;
    align-items: center;
}

.profile-page .draft-title {
    margin: 0 0 6px;
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--white);
}

.profile-page .draft-meta {
    display: flex;
    gap: 12px;
    align-items: center;
    justify-content: space-between;
}

.profile-page .draft-status {
    font-weight: 700;
    text-transform: uppercase;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.75rem;
}
.profile-page .draft-status.brouillon { background: rgba(255,255,255,0.02); color: rgba(255,255,255,0.9); border: 1px solid rgba(255,255,255,0.04); }
.profile-page .draft-status.online { background: rgba(162,3,1,0.12); color: var(--white); border: 1px solid rgba(162,3,1,0.18); }

.profile-page .draft-resume {
    margin: 8px 0;
    color: rgba(255,255,255,0.95);
    font-weight: 600;
}

.profile-page .draft-texte {
    color: rgba(255,255,255,0.92);
    margin-top: 8px;
    white-space: pre-wrap;
    line-height: 1.6;
}

.profile-page .draft-actions .btn { margin-left: 8px; }
.profile-page .section-list .item .btn { margin-right: 8px; }

.profile-page .articles-divider {
    width: 100px;
    height: 4px;
    background: linear-gradient(90deg, #7f1d1d, transparent);
    margin: 16px auto 24px;
    border-radius: 2px;
    box-shadow: 0 0 20px rgba(127, 29, 29, 0.5);
    display: block;
}


.profile-page .suivis .section-list,
.profile-page .liked .section-list {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-top: 12px;
    align-items: start;
}

.profile-page .suivis .section-list .item,
.profile-page .liked .section-list .item {
    background: rgba(255,255,255,0.03);
    padding: 12px 14px;
    border-radius: 6px;
    text-align: center;
    width: 100%;
}

.profile-page .suivis .section-list .item:only-child,
.profile-page .liked .section-list .item:only-child {
    grid-column: 1 / -1;
    justify-self: center;
    max-width: 60%;
}

@media (max-width: 900px) {
    .profile-page .suivis .section-list,
    .profile-page .liked .section-list {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .profile-page .suivis .section-list,
    .profile-page .liked .section-list {
        grid-template-columns: 1fr;
    }
}
.profile-page .small {
    font-size: .9rem;
    color: rgba(255,255,255,.85);
}
.profile-page .section-divider {
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, var(--white), transparent);
    margin: 8px auto 12px;
    border-radius: 2px;
}
.profile-page .empty {
    color: rgba(255,255,255,.6);
    font-style: italic;
} 


@media (max-width:600px) {
    .profile-page {
        padding: 16px;
        margin: 20px;
    }
    .profile-page .profile-title {
        font-size: 1.4rem;
    }
}
</style>



@endsection
