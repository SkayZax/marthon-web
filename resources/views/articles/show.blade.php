@extends('layout.app')

@section('title', 'Tout les articles')

@section('contenu')
<style>
@font-face {
    font-family: 'Zaza';
    src: url('{{ asset("fonts/ZazaZipGongh-Regular.ttf") }}') format('truetype');
    font-weight: normal;
    font-style: normal;
}

.article-show-wrapper {
    background: #000000;
    min-height: 100vh;
    padding: 4rem 0;
    position: relative;
    overflow: visible;
}

.article-show-wrapper::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: url('{{ asset("images/Grunge Overlay 32.jpg") }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0.7;
    mix-blend-mode: screen;
    pointer-events: none;
    z-index: 0;
}

.article-show-wrapper::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(255,255,255,0.03) 2px, rgba(255,255,255,0.03) 4px),
        repeating-linear-gradient(90deg, transparent, transparent 2px, rgba(255,255,255,0.03) 2px, rgba(255,255,255,0.03) 4px);
    pointer-events: none;
    opacity: 0.4;
    z-index: 0;
}

.article-show-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 0 1.5rem;
    position: relative;
    z-index: 1;
}

.article-header {
    margin-bottom: 3rem;
    animation: fadeInDown 0.8s ease;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.article-title {
    color: #ffffff;
    font-size: 3.5rem;
    font-weight: 900;
    font-family: 'Zaza', sans-serif;
    text-transform: uppercase;
    letter-spacing: 4px;
    margin: 0 0 1.5rem 0;
    line-height: 1.2;
    text-shadow: 2px 2px 0px #7f1d1d;
}

.article-divider {
    width: 150px;
    height: 3px;
    background: #7f1d1d;
    margin-top: 1rem;
    box-shadow: 0 0 10px rgba(127, 29, 29, 0.8);
}

.article-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
    margin-bottom: 2rem;
    color: rgba(255,255,255,0.7);
    font-size: 0.9rem;
    font-family: 'Roboto', sans-serif;
}

.article-meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.article-meta-item strong {
    color: #7f1d1d;
    font-weight: 600;
}

.article-image-wrapper {
    width: 100%;
    margin-bottom: 3rem;
    border-radius: 16px;
    overflow: hidden;
    position: relative;
    box-shadow: 0 8px 32px rgba(0,0,0,0.6);
    animation: fadeInUp 1s ease 0.2s both;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.article-image-wrapper img {
    width: 100%;
    height: auto;
    display: block;
    filter: grayscale(20%) contrast(1.1);
    transition: filter 0.3s ease;
}

.article-image-wrapper:hover img {
    filter: grayscale(0%) contrast(1.2);
}

.article-resume {
    background-color: #0b0b0b;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.05);
    padding: 2rem;
    margin-bottom: 3rem;
    position: relative;
    box-shadow: 0 8px 32px rgba(0,0,0,0.4);
    animation: fadeInUp 1s ease 0.4s both;
}

.article-resume::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #7f1d1d, transparent);
    opacity: 0.5;
}

.article-resume p {
    color: rgba(255,255,255,0.9);
    font-size: 1.1rem;
    line-height: 1.8;
    margin: 0;
    font-family: 'Roboto', sans-serif;
}

.article-content-section {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem;
    margin-bottom: 3rem;
}

@media (min-width: 768px) {
    .article-content-section {
        grid-template-columns: 2fr 1fr;
    }
}

.article-main-content {
    background-color: #0b0b0b;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.05);
    padding: 2.5rem;
    position: relative;
    box-shadow: 0 8px 32px rgba(0,0,0,0.4);
    animation: fadeInUp 1s ease 0.6s both;
}

.article-main-content::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #7f1d1d, transparent);
    opacity: 0.5;
}

.article-main-content h2 {
    font-family: 'Roboto', sans-serif;
    font-size: 1.5rem;
    margin-top: 0;
    margin-bottom: 1.5rem;
    color: #ffffff;
    border-bottom: 2px solid rgba(127, 29, 29, 0.3);
    padding-bottom: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.article-main-content h2::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 60px;
    height: 2px;
    background: #7f1d1d;
    box-shadow: 0 0 10px rgba(127, 29, 29, 0.8);
}

.article-main-content p {
    color: rgba(255,255,255,0.9);
    font-size: 1rem;
    line-height: 1.9;
    margin-bottom: 1.5rem;
    font-family: 'Roboto', sans-serif;
}

.article-main-content p:last-child {
    margin-bottom: 0;
}

.article-sidebar {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.article-card {
    background-color: #0b0b0b;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.05);
    padding: 2rem;
    position: relative;
    box-shadow: 0 8px 32px rgba(0,0,0,0.4);
    animation: fadeInUp 1s ease 0.8s both;
}

.article-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #7f1d1d, transparent);
    opacity: 0.5;
}

.article-card h3 {
    font-family: 'Roboto', sans-serif;
    font-size: 1.2rem;
    margin-top: 0;
    margin-bottom: 1.5rem;
    color: #ffffff;
    border-bottom: 2px solid rgba(127, 29, 29, 0.3);
    padding-bottom: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.article-card ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.article-card ul li {
    color: rgba(255,255,255,0.9);
    font-size: 0.95rem;
    line-height: 1.8;
    margin-bottom: 0.75rem;
    padding-left: 1.5rem;
    position: relative;
    font-family: 'Roboto', sans-serif;
}

.article-card ul li::before {
    content: '→';
    position: absolute;
    left: 0;
    color: #7f1d1d;
    font-weight: bold;
}

.article-card .likes-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-top: 1rem;
}

.article-card .like-stat {
    text-align: center;
    padding: 1rem;
    background: rgba(255,255,255,0.03);
    border-radius: 8px;
    border-left: 3px solid #7f1d1d;
}

.article-card .like-stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #7f1d1d;
    display: block;
    margin-bottom: 0.25rem;
}

.article-card .like-stat-label {
    font-size: 0.75rem;
    color: rgba(255,255,255,0.7);
    text-transform: uppercase;
    letter-spacing: 1px;
}

.comments-section {
    background-color: #0b0b0b;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.05);
    padding: 1.5rem;
    position: relative;
    box-shadow: 0 8px 32px rgba(0,0,0,0.4);
    margin-bottom: 3rem;
    animation: fadeInUp 1s ease 1s both;
}

.comments-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #7f1d1d, transparent);
    opacity: 0.5;
}

.comments-section h2 {
    font-family: 'Roboto', sans-serif;
    font-size: 1.2rem;
    margin-top: 0;
    margin-bottom: 1.25rem;
    color: #ffffff;
    border-bottom: 2px solid rgba(127, 29, 29, 0.3);
    padding-bottom: 0.5rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    position: relative;
}

.comments-section h2::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 60px;
    height: 2px;
    background: #7f1d1d;
    box-shadow: 0 0 10px rgba(127, 29, 29, 0.8);
}

.comment-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.comment-item {
    background: rgba(255,255,255,0.03);
    border-radius: 8px;
    padding: 0.9rem 1rem;
    margin-bottom: 0.9rem;
    border-left: 2px solid #7f1d1d;
    transition: all 0.3s ease;
}

.comment-item:hover {
    background: rgba(255,255,255,0.05);
    border-left-color: #991b1b;
    transform: translateX(4px);
}

.comment-item:last-child {
    margin-bottom: 0;
}

.comment-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.comment-author {
    color: #7f1d1d;
    font-weight: 700;
    font-size: 0.8rem;
    font-family: 'Roboto', sans-serif;
}

.comment-date {
    color: rgba(255,255,255,0.5);
    font-size: 0.75rem;
    font-family: 'Roboto', sans-serif;
}

.comment-content {
    color: rgba(255,255,255,0.9);
    font-size: 0.85rem;
    line-height: 1.6;
    font-family: 'Roboto', sans-serif;
}

.no-comments {
    color: rgba(255,255,255,0.6);
    font-style: italic;
    text-align: center;
    padding: 1rem;
    font-size: 0.85rem;
    font-family: 'Roboto', sans-serif;
}

.back-link {
    text-align: center;
    margin-top: 3rem;
    animation: fadeInUp 1s ease 1.2s both;
}

.back-link a {
    display: inline-block;
    padding: 1rem 2rem;
    background-color: #7f1d1d;
    color: #ffffff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    font-family: 'Roboto', sans-serif;
    box-shadow: 0 4px 16px rgba(127, 29, 29, 0.3);
}

.back-link a:hover {
    background-color: #9b2525;
    box-shadow: 0 6px 24px rgba(127, 29, 29, 0.5);
    transform: translateY(-2px);
}

.media-link {
    display: inline-block;
    color: #7f1d1d;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border-bottom: 1px solid transparent;
    font-family: 'Roboto', sans-serif;
}

.media-link:hover {
    color: #ffffff;
    border-bottom-color: #7f1d1d;
}
//* =========================
   LIKE / DISLIKE – FINAL
========================= */

.likes-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

/* bouton commun */
.like-stat {
    all: unset;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    padding: 1.2rem 1rem;
    border-radius: 10px;

    background: linear-gradient(
            180deg,
            rgba(20,20,20,0.95),
            rgba(5,5,5,0.95)
    );

    border: 1px solid rgba(255,255,255,0.08);
    position: relative;
    transition: all 0.25s ease;
}

/* glow subtil */
.like-stat::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(
            circle at top,
            rgba(127,29,29,0.25),
            transparent 70%
    );
    opacity: 0;
    transition: opacity 0.3s ease;
}

.like-stat:hover::before {
    opacity: 1;
}

/* TEXTE – ULTRA LISIBLE */
.like-stat-value {
    color: #ffffff;
    font-size: 1.7rem;
    font-weight: 900;
    letter-spacing: 1px;
    text-shadow:
            0 0 6px rgba(0,0,0,0.9),
            0 0 12px rgba(127,29,29,0.7);
}

.like-stat-label {
    margin-top: 0.35rem;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: rgba(255,255,255,0.85);
    text-shadow: 0 0 4px rgba(0,0,0,0.9);
}

/* ===== LIKE POSITIF ===== */
.like-button-clickable {
    border-left: 4px solid #7f1d1d;
}

.like-button-clickable:hover {
    transform: translateY(-2px);
    box-shadow: 0 0 25px rgba(127,29,29,0.5);
}

/* ===== DISLIKE ===== */
.dislike-button-clickable {
    border-left: 4px solid #555;
}

.dislike-button-clickable:hover {
    transform: translateY(-2px);
    box-shadow: 0 0 20px rgba(255,255,255,0.2);
}

/* click feedback */
.like-stat:active {
    transform: scale(0.96);
}





@media (max-width: 768px) {
    .article-title {
        font-size: 2rem;
        letter-spacing: 2px;
    }
    
    .article-content-section {
        grid-template-columns: 1fr;
    }
    
    .article-card .likes-stats {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="article-show-wrapper">
    <div class="article-show-container">
        <div class="article-header">
            <h1 class="article-title">{{ $article->titre }}</h1>
            <div class="article-divider"></div>
            
            <div class="article-meta">
                <div class="article-meta-item">
                    <strong>Auteur :</strong>
                    <span>{{ $article->editeur->name ?? ('User ' . $article->user_id) }}</span>
                </div>
                <div class="article-meta-item">
                    <strong>Date :</strong>
                    <span>{{ $article->created_at?->format('d/m/Y H:i') }}</span>
                </div>
                <div class="article-meta-item">
                    <strong>Vues :</strong>
                    <span>{{ $article->nb_vues }}</span>
                </div>
                @if($article->en_ligne)
                    <div class="article-meta-item">
                        <strong>Statut :</strong>
                        <span style="color: #7f1d1d;">En ligne</span>
                    </div>
                @endif
            </div>
        </div>

        @if($article->image)
            <div class="article-image-wrapper">
                <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}">
            </div>
        @endif

        @if($article->resume)
            <div class="article-resume">
                <p>{{ $article->resume }}</p>
            </div>
        @endif
        @if(!empty($article->media))
            <audio controls preload="metadata" style="width: 100%;">
                <source src="{{ $article->media }}" type="audio/mpeg">
                Votre navigateur ne supporte pas l’audio HTML5.
            </audio>
        @endif


        <div class="article-content-section">
            <div class="article-main-content">
                <h2>Contenu</h2>
                <p>{{ $article->texte }}</p>
                
                @if($article->media)
                    <p>
                        <strong style="color: #7f1d1d;">Média :</strong>
                        <a href="{{ $article->media }}" class="media-link" target="_blank" rel="noopener noreferrer">{{ $article->media }}</a>
                    </p>
                @endif
            </div>

            <div class="article-sidebar">
                <div class="article-card">
                    <h3>Caractéristiques</h3>
                    <ul>
                        <li><strong>Rythme :</strong> {{ $article->rythme->texte ?? 'N/A' }}</li>
                        <li><strong>Accessibilité :</strong> {{ $article->accessibilite->texte ?? 'N/A' }}</li>
                        <li><strong>Conclusion :</strong> {{ $article->conclusion->texte ?? 'N/A' }}</li>
                    </ul>
                </div>

                <h3>Votre avis</h3>
                <div class="likes-stats">
                    <form action="{{ route('articles.like', $article->id) }}" method="POST" style="all: unset; cursor: pointer;">
                        @csrf
                        <input type="hidden" name="nature" value="1">
                        <button type="submit" class="like-stat like-button-clickable" style="width: 100%; text-align: center;">
                            <span class="like-stat-value">{{ $likesPositifs }}</span>
                            <span class="like-stat-label">Positifs 👍</span>
                        </button>
                    </form>

                    <form action="{{ route('articles.like', $article->id) }}" method="POST" style="all: unset; cursor: pointer;">
                        @csrf
                        <input type="hidden" name="nature" value="0">
                        <button type="submit" class="like-stat dislike-button-clickable" style="width: 100%; text-align: center;">
                            <span class="like-stat-value">{{ $likesNegatifs }}</span>
                            <span class="like-stat-label">Négatifs 👎</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="comments-section">
            <h2>Commentaires</h2>
            
            @if($article->avis->isEmpty())
                <p class="no-comments">Aucun commentaire pour le moment.</p>
            @else
                <ul class="comment-list">
                    @foreach($article->avis as $avis)
                        <li class="comment-item">
                            <div class="comment-header">
                                <span class="comment-author">{{ $avis->user->name ?? ('User ' . $avis->user_id) }}</span>
                                <span class="comment-date">{{ $avis->created_at?->format('d/m/Y H:i') }}</span>
                            </div>
                            <p class="comment-content">{{ $avis->contenu }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="back-link">
            <a href="{{ route('accueil') }}">Retour à l'accueil</a>
        </div>
    </div>
</div>

@endsection
