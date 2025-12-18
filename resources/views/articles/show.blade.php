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

        .like-button-clickable,
        .dislike-button-clickable {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .like-button-clickable:hover,
        .dislike-button-clickable:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(127,29,29,0.4);
            background: rgba(255,255,255,0.1);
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
            padding: 1rem 1.25rem;
            background-color: rgba(11, 11, 11, 0.6);
            border: 1px solid rgba(255,255,255,0.08);
            border-left: 3px solid #7f1d1d;
            border-radius: 8px;
            color: rgba(255,255,255,0.8);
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
            max-height: 400px;
            height: auto;
            object-fit: cover;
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

        .comment-item.hidden {
            display: none;
        }

        .load-more-comments-btn {
            background-color: #0b0b0b;
            border: 1px solid rgba(255,255,255,0.1);
            color: #ffffff;
            padding: 0.875rem 2rem;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
            font-family: 'Roboto', sans-serif;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-top: 1rem;
            width: 100%;
        }

        .load-more-comments-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #7f1d1d, transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .load-more-comments-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(127, 29, 29, 0.3);
            border-color: rgba(255,255,255,0.2);
            background-color: #0f0f0f;
        }

        .load-more-comments-btn:hover::before {
            opacity: 1;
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

        .audio-player-wrapper {
            background-color: #0b0b0b;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.05);
            padding: 2rem;
            margin-bottom: 3rem;
            position: relative;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
            animation: fadeInUp 1s ease 0.3s both;
        }

        .audio-player-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #7f1d1d, transparent);
            opacity: 0.5;
        }

        .audio-player-title {
            font-family: 'Roboto', sans-serif;
            font-size: 1rem;
            margin-top: 0;
            margin-bottom: 1.5rem;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .audio-player-title svg {
            width: 20px;
            height: 20px;
            fill: #7f1d1d;
        }

        .audio-player-controls {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            margin-bottom: 1rem;
        }

        .audio-play-btn {
            background-color: #7f1d1d;
            border: none;
            color: #ffffff;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            flex-shrink: 0;
            box-shadow: 0 4px 16px rgba(127, 29, 29, 0.3);
        }

        .audio-play-btn:hover {
            background-color: #9a2525;
            transform: scale(1.1);
            box-shadow: 0 6px 24px rgba(127, 29, 29, 0.5);
        }

        .audio-play-btn svg {
            width: 24px;
            height: 24px;
            fill: currentColor;
        }

        .audio-progress-container {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .audio-progress-bar {
            flex: 1;
            height: 6px;
            background-color: rgba(255,255,255,0.1);
            border-radius: 3px;
            position: relative;
            cursor: pointer;
            overflow: hidden;
        }

        .audio-progress-filled {
            height: 100%;
            background: linear-gradient(90deg, #7f1d1d, #9a2525);
            border-radius: 3px;
            width: 0%;
            transition: width 0.1s linear;
            box-shadow: 0 0 10px rgba(127, 29, 29, 0.5);
        }

        .audio-progress-bar:hover .audio-progress-filled {
            box-shadow: 0 0 15px rgba(127, 29, 29, 0.8);
        }

        .audio-time {
            color: rgba(255,255,255,0.7);
            font-size: 0.85rem;
            font-family: 'Roboto', sans-serif;
            min-width: 90px;
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .audio-volume-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .audio-volume-btn {
            background: transparent;
            border: none;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
            padding: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.3s ease;
        }

        .audio-volume-btn:hover {
            color: #7f1d1d;
        }

        .audio-volume-btn svg {
            width: 20px;
            height: 20px;
            fill: currentColor;
        }

        .audio-volume-slider {
            width: 80px;
            height: 4px;
            background-color: rgba(255,255,255,0.1);
            border-radius: 2px;
            position: relative;
            cursor: pointer;
            display: none;
        }

        .audio-volume-container:hover .audio-volume-slider {
            display: block;
        }

        .audio-volume-filled {
            height: 100%;
            background: #7f1d1d;
            border-radius: 2px;
            width: 70%;
            transition: width 0.1s linear;
        }

        .audio-player-wrapper audio {
            display: none;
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


        /* --- NOUVEAU STYLE FORMULAIRE COMMENTAIRE --- */
        .comment-form-container {
            margin-bottom: 2.5rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .comment-textarea {
            width: 100%;
            background-color: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.1);
            color: #ffffff;
            padding: 1rem;
            border-radius: 8px;
            font-family: 'Roboto', sans-serif;
            min-height: 100px;
            resize: vertical;
            margin-bottom: 1rem;
            transition: border-color 0.3s ease;
        }

        .comment-textarea:focus {
            outline: none;
            border-color: #7f1d1d;
            background-color: rgba(255,255,255,0.05);
        }

        .btn-comment-submit {
            display: inline-block;
            padding: 10px 24px;
            background-color: var(--white);
            color: var(--black);
            border: none;
            text-decoration: none;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 1px;
            cursor: pointer;
            font-family: 'Roboto', sans-serif;
            /* Le clip-path style profil */
            clip-path: polygon(
                    0% 12%, 2% 0%, 5% 8%, 8% 3%, 12% 0%, 15% 10%, 18% 2%, 22% 0%, 25% 8%, 28% 5%,
                    32% 0%, 35% 12%, 38% 3%, 42% 0%, 45% 10%, 48% 5%, 52% 0%, 55% 8%, 58% 3%,
                    62% 0%, 65% 12%, 68% 5%, 72% 0%, 75% 10%, 78% 2%, 82% 0%, 85% 8%, 88% 5%,
                    92% 0%, 95% 12%, 98% 3%, 100% 0%, 100% 100%, 98% 97%, 95% 100%, 92% 92%, 88% 100%,
                    85% 95%, 82% 100%, 78% 90%, 75% 100%, 72% 95%, 68% 100%, 65% 88%, 62% 100%, 58% 92%,
                    55% 100%, 52% 90%, 48% 100%, 45% 95%, 42% 100%, 38% 88%, 35% 100%, 32% 92%, 28% 100%,
                    25% 90%, 22% 100%, 18% 95%, 15% 100%, 12% 88%, 8% 100%, 5% 92%, 2% 100%, 0% 95%
            );
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-comment-submit:hover {
            background-color: #7f1d1d;
            color: #ffffff;
            transform: translateY(-2px);
        }

        .login-needed-msg {
            background: rgba(255,255,255,0.02);
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px dashed rgba(255,255,255,0.1);
            text-align: center;
            color: rgba(255,255,255,0.6);
            margin-bottom: 2rem;
        }

        .login-needed-msg a {
            color: #7f1d1d;
            text-decoration: none;
            font-weight: bold;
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
                        <a href="{{ route('home', ['iduser' => $article->editeur->id ?? $article->user_id]) }}">
                            {{ $article->editeur->name ?? ('User ' . $article->user_id) }}
                        </a>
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

                {{-- Bouton Modifier si l'utilisateur connecté est l'auteur --}}
                @auth
                    @if(auth()->id() === $article->user_id)
                        <div style="margin-top: 1rem;">
                            <a href="{{ route('articles.edit', $article->id) }}"
                               style="display: inline-block; padding: 0.5rem 1rem; background: #7f1d1d; color: #fff; border-radius: 6px; text-decoration: none; font-weight: 600;">
                                Modifier
                            </a>
                        </div>
                    @endif
                @endauth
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
                <div class="audio-player-wrapper">
                    <h3 class="audio-player-title">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                        </svg>
                        Lecteur Audio
                    </h3>
                    <audio id="article-audio" preload="metadata">
                        <source src="{{ $article->media }}" type="audio/mpeg">
                        Votre navigateur ne supporte pas l'audio HTML5.
                    </audio>
                    <div class="audio-player-controls">
                        <button class="audio-play-btn" id="audio-play-btn">
                            <svg id="play-icon" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                            <svg id="pause-icon" viewBox="0 0 24 24" style="display: none;">
                                <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/>
                            </svg>
                        </button>
                        <div class="audio-progress-container">
                            <div class="audio-progress-bar" id="audio-progress-bar">
                                <div class="audio-progress-filled" id="audio-progress-filled"></div>
                            </div>
                            <div class="audio-time">
                                <span id="audio-current-time">0:00</span> / <span id="audio-duration">0:00</span>
                            </div>
                        </div>
                        <div class="audio-volume-container">
                            <button class="audio-volume-btn" id="audio-volume-btn">
                                <svg id="volume-icon" viewBox="0 0 24 24">
                                    <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>
                                </svg>
                                <svg id="volume-mute-icon" viewBox="0 0 24 24" style="display: none;">
                                    <path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/>
                                </svg>
                            </button>
                            <div class="audio-volume-slider" id="audio-volume-slider">
                                <div class="audio-volume-filled" id="audio-volume-filled"></div>
                            </div>
                        </div>
                    </div>
                </div>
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

                    <div class="article-card">
                        <h3>Likes</h3>
                        <div class="likes-stats">
                            <form action="{{ route('articles.like', $article->id) }}" method="POST" style="all: unset; cursor: pointer;">
                                @csrf
                                <input type="hidden" name="nature" value="1">
                                <button type="submit" class="like-stat like-button-clickable">
                                    <span class="like-stat-value">{{ $likesPositifs }}</span>
                                    <span class="like-stat-label">Positifs 👍</span>
                                </button>
                            </form>

                            <form action="{{ route('articles.like', $article->id) }}" method="POST" style="all: unset; cursor: pointer;">
                                @csrf
                                <input type="hidden" name="nature" value="0">
                                <button type="submit" class="like-stat dislike-button-clickable">
                                    <span class="like-stat-value">{{ $likesNegatifs }}</span>
                                    <span class="like-stat-label">Négatifs 👎</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="comments-section">
                <h2>Commentaires</h2>


                @if(session('success'))

                        {{ session('success') }}

                @endif

                @auth
                    <div class="comment-form-container">
                        <form action="{{ route('articles.avis.store', $article->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                    <textarea
                            name="contenu"
                            class="comment-textarea"
                            placeholder="Rédiger un avis sur cet article..."
                            required></textarea>
                            </div>

                            @error('contenu')
                            <p style="color: #7f1d1d; font-size: 0.8rem; margin-bottom: 1rem;">{{ $message }}</p>
                            @enderror

                            <button type="submit" class="btn-comment-submit">Publier l'avis</button>
                        </form>
                    </div>
                @else
                    <div class="login-needed-msg">
                        Vous devez être <a href="{{ route('login') }}">connecté</a> pour laisser un avis.
                    </div>
                @endauth

                @if($article->avis->isEmpty())
                    <p class="no-comments">Aucun commentaire pour le moment.</p>
                @else
                    <ul class="comment-list" id="comments-list">
                        @foreach($article->avis as $index => $avis)
                            <li class="comment-item {{ $index >= 3 ? 'hidden' : '' }}" data-index="{{ $index }}">
                                <div class="comment-header">
                                    <a class="comment-author" href="{{ route('home', ['iduser' => $avis->user->id ?? $avis->user_id]) }}">
                                        {{ $avis->user->name ?? ('User ' . $avis->user_id) }}
                                    </a>
                                    <span class="comment-date">{{ $avis->created_at?->format('d/m/Y H:i') }}</span>
                                </div>
                                <p class="comment-content">{{ $avis->contenu }}</p>
                            </li>
                        @endforeach
                    </ul>
                    @if($article->avis->count() > 3)
                        <button type="button" class="load-more-comments-btn" id="load-more-comments">
                            VOIR PLUS DE COMMENTAIRES
                        </button>
                    @endif
                @endif
            </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loadMoreBtn = document.getElementById('load-more-comments');
            const itemsPerLoad = 3;

            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    const hiddenItems = document.querySelectorAll('.comment-item.hidden');
                    let shown = 0;

                    hiddenItems.forEach(function(item) {
                        if (shown < itemsPerLoad) {
                            item.classList.remove('hidden');
                            item.style.animation = 'fadeInUp 0.5s ease';
                            shown++;
                        }
                    });

                    const remainingHidden = document.querySelectorAll('.comment-item.hidden').length;
                    if (remainingHidden === 0) {
                        loadMoreBtn.style.display = 'none';
                    }
                });
            }

            const audio = document.getElementById('article-audio');
            if (audio) {
                const playBtn = document.getElementById('audio-play-btn');
                const playIcon = document.getElementById('play-icon');
                const pauseIcon = document.getElementById('pause-icon');
                const progressBar = document.getElementById('audio-progress-bar');
                const progressFilled = document.getElementById('audio-progress-filled');
                const currentTimeEl = document.getElementById('audio-current-time');
                const durationEl = document.getElementById('audio-duration');
                const volumeBtn = document.getElementById('audio-volume-btn');
                const volumeIcon = document.getElementById('volume-icon');
                const volumeMuteIcon = document.getElementById('volume-mute-icon');
                const volumeSlider = document.getElementById('audio-volume-slider');
                const volumeFilled = document.getElementById('audio-volume-filled');

                function formatTime(seconds) {
                    const mins = Math.floor(seconds / 60);
                    const secs = Math.floor(seconds % 60);
                    return `${mins}:${secs.toString().padStart(2, '0')}`;
                }

                function updateProgress() {
                    const progress = (audio.currentTime / audio.duration) * 100;
                    progressFilled.style.width = progress + '%';
                    currentTimeEl.textContent = formatTime(audio.currentTime);
                }

                function updateDuration() {
                    if (audio.duration) {
                        durationEl.textContent = formatTime(audio.duration);
                    }
                }

                playBtn.addEventListener('click', function() {
                    if (audio.paused) {
                        audio.play();
                        playIcon.style.display = 'none';
                        pauseIcon.style.display = 'block';
                    } else {
                        audio.pause();
                        playIcon.style.display = 'block';
                        pauseIcon.style.display = 'none';
                    }
                });

                progressBar.addEventListener('click', function(e) {
                    const rect = progressBar.getBoundingClientRect();
                    const percent = (e.clientX - rect.left) / rect.width;
                    audio.currentTime = percent * audio.duration;
                });

                audio.addEventListener('loadedmetadata', updateDuration);
                audio.addEventListener('timeupdate', updateProgress);
                audio.addEventListener('ended', function() {
                    playIcon.style.display = 'block';
                    pauseIcon.style.display = 'none';
                });

                volumeBtn.addEventListener('click', function() {
                    if (audio.muted) {
                        audio.muted = false;
                        volumeIcon.style.display = 'block';
                        volumeMuteIcon.style.display = 'none';
                    } else {
                        audio.muted = true;
                        volumeIcon.style.display = 'none';
                        volumeMuteIcon.style.display = 'block';
                    }
                });

                volumeSlider.addEventListener('click', function(e) {
                    const rect = volumeSlider.getBoundingClientRect();
                    const percent = (e.clientX - rect.left) / rect.width;
                    audio.volume = Math.max(0, Math.min(1, percent));
                    volumeFilled.style.width = (audio.volume * 100) + '%';
                });

                audio.volume = 0.7;
                volumeFilled.style.width = '70%';
            }
        });
    </script>

@endsection
