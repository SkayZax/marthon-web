@extends('layout.app')
@section('title', $user->name)

@section('contenu')

    <div class="articles-container">
        <div class="articles-wrapper">

            {{-- Infos utilisateur --}}
            <div class="articles-header">
                <h1 class="articles-title">{{ $user->name }}</h1>
                @php
                    use Illuminate\Support\Facades\Storage;

                    $avatarUrl = ($user->avatar && Storage::disk('public')->exists($user->avatar))
                        ? asset('storage/' . $user->avatar)
                        : asset('images/no-profile-picture.png');
                @endphp

                <img src="{{ $avatarUrl }}"
                     alt="Avatar de {{ $user->name }}"
                     class="avatar">

                <div class="user-stats">
                    Followers : {{ $user->suiveurs->count() }} |
                    Suivi : {{ $user->suivis->count() }}
                </div>

                @auth
                    @if(auth()->id() != $user->id)
                        <form action="{{ route('user.follow', $user->id) }}" method="POST" class="follow-form">
                            @csrf
                            <button type="submit" class="btn follow-btn">
                                {{ $estSuivi ? 'Se désabonner' : 'Suivre' }}
                            </button>
                        </form>
                    @endif
                @endauth
            </div>

            {{-- Articles écrits --}}
            @if($user->mesArticles->count())
                <div class="articles-section">
                    <div class="articles-header">
                        <h2 class="articles-title">Articles écrits</h2>
                        <div class="articles-divider"></div>
                    </div>
                    <div class="articles-grid">
                        @foreach($user->mesArticles as $article)
                            <x-article.article-card :article="$article" />
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Articles aimés --}}
            @if($user->likes->count())
                <div class="articles-section">
                    <div class="articles-header">
                        <h2 class="articles-title">Articles aimés</h2>
                        <div class="articles-divider"></div>
                    </div>
                    <div class="articles-grid">
                        @foreach($user->likes as $article)
                            <x-article.article-card :article="$article" />
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Rythmes préférés --}}
            @if($rythmesPref->count())
                <div class="articles-section">
                    <div class="articles-header">
                        <h2 class="articles-title">Rythmes préférés</h2>
                        <div class="articles-divider"></div>
                    </div>
                    <div class="articles-grid">
                        @foreach($rythmesPref as $rythme)
                            <div class="stat-card">
                                <div class="stat-number">{{ $rythme->texte ?? 'N/A' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($accessibilitesPref->count())
                <div class="articles-section">
                    <div class="articles-header">
                        <h2 class="articles-title">Accessibilités préférées</h2>
                        <div class="articles-divider"></div>
                    </div>
                    <div class="articles-grid">
                        @foreach($accessibilitesPref as $accessibilite)
                            <div class="stat-card">
                                <div class="stat-number">{{ $accessibilite->texte ?? 'N/A' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>

    <style>
        /* Font */
        @font-face {
            font-family: 'Zaza';
            src: url('{{ asset("fonts/ZazaZipGongh-Regular.ttf") }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        /* Global */
        body {
            background-color: var(--black);
            color: var(--white);
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
            background-image: url('{{ asset("images/Grunge Overlay 32.jpg") }}');
        }

        /* Container */
        .articles-container {
            width: 85%;
            max-width: 900px;
            margin: 60px auto;
            padding: 28px;
            background-color: var(--black);
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.6);
        }

        /* Header */
        .articles-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .articles-title {
            font-family: 'Zaza', sans-serif;
            font-size: 3rem;
            text-align: center;
            color: var(--white);
            margin: 0;
        }

        .avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--black);
        }

        .user-stats {
            margin-top: 1rem;
            font-size: 1rem;
            color: var(--white);
        }

        /* Button */
        .btn {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 0;
            background-color: var(--white);
            color: var(--black);
            border: none;
            text-transform: uppercase;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.18s ease, color 0.12s ease;
        }

        .btn:hover {
            background-color: var(--red);
            color: var(--white);
        }

        .follow-form {
            margin-top: 1rem;
        }

        /* Articles Grid */
        .articles-section {
            margin-top: 40px;
        }

        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 16px;
            margin-top: 12px;
        }

        .articles-divider {
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #7f1d1d, transparent);
            margin: 16px auto 24px;
            border-radius: 2px;
            box-shadow: 0 0 20px rgba(127, 29, 29, 0.5);
        }

        /* Stat Cards */
        .stat-card {
            background: rgba(255,255,255,0.03);
            padding: 16px;
            border-radius: 8px;
            text-align: center;
        }

        .stat-number {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--white);
        }

        /* Responsive */
        @media (max-width: 900px) {
            .articles-grid {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            }
        }

        @media (max-width: 600px) {
            .articles-container {
                width: 95%;
                padding: 16px;
                margin: 20px auto;
            }
            .articles-title {
                font-size: 2rem;
            }
            .articles-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

@endsection