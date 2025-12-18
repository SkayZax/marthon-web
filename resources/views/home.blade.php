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
                     style="width:120px;height:120px;border-radius:50%;margin-top:1rem;">

                <div style="margin-top:1rem;">
                    Followers : {{ $user->suiveurs->count() }} |
                    Suivi : {{ $user->suivis->count() }}
                </div>

                @auth
                    @if(auth()->id() != $user->id)
                        <form action="{{ route('user.follow', $user->id) }}" method="POST" style="margin-top:1rem;">
                            @csrf
                            <button type="submit" class="article-link">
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

@endsection