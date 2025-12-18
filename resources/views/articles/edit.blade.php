@extends('layout.app')

@section('title', 'Modifier un article')

@section('contenu')
    <div class="article-edit-page">
        <svg class="page-scribble page-scribble-top" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2000 12" preserveAspectRatio="none">
            <path d="M0,6 C15,0 30,12 45,2 C60,10 75,1 90,11 C105,0 120,12 135,3 C150,9 165,1 180,10 C195,2 210,11 225,0 C240,12 255,1 270,10 C285,3 300,9 315,1 C330,11 345,2 360,10 C375,0 390,12 405,3 C420,9 435,1 450,11 C465,0 480,12 495,2 C510,10 525,1 540,11 C555,0 570,12 585,3 C600,9 615,1 630,10 C645,2 660,11 675,0 C690,12 705,1 720,10 C735,3 750,9 765,1 C780,11 795,2 810,10 C825,0 840,12 855,3 C870,9 885,1 900,11 C915,0 930,12 945,2 C960,10 975,1 990,11 C1005,0 1020,12 1035,3 C1050,9 1065,1 1080,10 C1095,2 1110,11 1125,0 C1140,12 1155,1 1170,10 C1185,3 1200,9 1215,1 C1230,11 1245,2 1260,10 C1275,0 1290,12 1305,3 C1320,9 1335,1 1350,11 C1365,0 1380,12 1395,2 C1410,10 1425,1 1440,11 C1455,0 1470,12 1485,3 C1500,9 1515,1 1530,10 C1545,2 1560,11 1575,0 C1590,12 1605,1 1620,10 C1635,3 1650,9 1665,1 C1680,11 1695,2 1710,10 C1725,0 1740,12 1755,3 C1770,9 1785,1 1800,11 C1815,0 1830,12 1845,2 C1860,10 1875,1 1890,11 C1905,2 1920,11 1935,3 C1950,9 1965,1 1980,10 L2000,6"
                  stroke="var(--white)"
                  stroke-width="3"
                  fill="none"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  vector-effect="non-scaling-stroke"/>
        </svg>

        <h1 class="page-heading">Modifier un article</h1>

        <form action="{{ route('articles.update', $article->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-row">
                    <label for="titre">Titre</label>
                    <input id="titre" class="form-control" name="titre" type="text" value="{{ old('titre', $article->titre) }}" required>
                    @error('titre')<p style="color:red;">{{ $message }}</p>@enderror
                </div>

                <div class="form-row">
                    <label for="resume">Résumé</label>
                    <textarea id="resume" class="form-control" name="resume" required>{{ old('resume', $article->resume) }}</textarea>
                    @error('resume')<p style="color:red;">{{ $message }}</p>@enderror
                </div>

                <div class="form-row">
                    <label for="texte">Contenu</label>
                    <textarea id="texte" class="form-control" name="texte" required>{{ old('texte', $article->texte) }}</textarea>
                    @error('texte')<p style="color:red;">{{ $message }}</p>@enderror
                </div>

                <div class="form-row">
                    <label for="image">Image (URL)</label>
                    <input id="image" class="form-control" name="image" type="url" value="{{ old('image', $article->image) }}" placeholder="https://exemple.com/image.jpg">
                    @error('image')<p style="color:red;">{{ $message }}</p>@enderror
                </div>

                <div class="form-row">
                    <label for="media">Média (audio / vidéo URL)</label>
                    <input id="media" class="form-control" name="media" type="url" value="{{ old('media', $article->media) }}" placeholder="https://exemple.com/audio/son.mp3">
                    @error('media')<p style="color:red;">{{ $message }}</p>@enderror
                </div>

                <div class="form-row">
                    <label for="rythme_id">Rythme</label>
                    <div class="select-wrap">
                        <select id="rythme_id" class="form-control" name="rythme_id" required>
                            @foreach($rythmes as $rythme)
                                <option value="{{ $rythme->id }}" {{ (string)old('rythme_id', $article->rythme_id) === (string)$rythme->id ? 'selected' : '' }}>{{ $rythme->texte }}</option>
                            @endforeach
                        </select>
                        <svg class="select-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" aria-hidden="true" focusable="false">
                            <polyline points="4 7 10 13 16 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    @error('rythme_id')<p style="color:red;">{{ $message }}</p>@enderror
                </div>

                <div class="form-row">
                    <label for="accessibilite_id">Accessibilité</label>
                    <div class="select-wrap">
                        <select id="accessibilite_id" class="form-control" name="accessibilite_id" required>
                            @foreach($accessibilites as $accessibilite)
                                <option value="{{ $accessibilite->id }}" {{ (string)old('accessibilite_id', $article->accessibilite_id) === (string)$accessibilite->id ? 'selected' : '' }}>{{ $accessibilite->texte }}</option>
                            @endforeach
                        </select>
                        <svg class="select-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" aria-hidden="true" focusable="false">
                            <polyline points="4 7 10 13 16 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    @error('accessibilite_id')<p style="color:red;">{{ $message }}</p>@enderror
                </div>

                <div class="form-row">
                    <label for="conclusion_id">Conclusion</label>
                    <div class="select-wrap">
                        <select id="conclusion_id" class="form-control" name="conclusion_id" required>
                            @foreach($conclusions as $conclusion)
                                <option value="{{ $conclusion->id }}" {{ (string)old('conclusion_id', $article->conclusion_id) === (string)$conclusion->id ? 'selected' : '' }}>{{ $conclusion->texte }}</option>
                            @endforeach
                        </select>
                        <svg class="select-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" aria-hidden="true" focusable="false">
                            <polyline points="4 7 10 13 16 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    @error('conclusion_id')<p style="color:red;">{{ $message }}</p>@enderror
                </div>

                <div class="form-row form-row--center">
                    <label class="toggle-wrapper" for="en_ligne">
                        <input class="toggle-checkbox" type="checkbox" name="en_ligne" id="en_ligne" value="1" {{ old('en_ligne', $article->en_ligne) ? 'checked' : '' }}>

                        <div class="toggle-container" aria-hidden="true">
                            <div class="toggle-button"></div>
                        </div>

                        <span class="checkbox-label-text">Mettre en ligne</span>
                    </label>
                </div>

                <div style="text-align:center; margin-top: 6px;">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </div>

            </div>
        </form>

        <svg class="page-scribble page-scribble-bottom" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2000 12" preserveAspectRatio="none">
            <path d="M0,6 C15,0 30,12 45,2 C60,10 75,1 90,11 C105,0 120,12 135,3 C150,9 165,1 180,10 C195,2 210,11 225,0 C240,12 255,1 270,10 C285,3 300,9 315,1 C330,11 345,2 360,10 C375,0 390,12 405,3 C420,9 435,1 450,11 C465,0 480,12 495,2 C510,10 525,1 540,11 C555,0 570,12 585,3 C600,9 615,1 630,10 C645,2 660,11 675,0 C690,12 705,1 720,10 C735,3 750,9 765,1 C780,11 795,2 810,10 C825,0 840,12 855,3 C870,9 885,1 900,11 C915,0 930,12 945,2 C960,10 975,1 990,11 C1005,0 1020,12 1035,3 C1050,9 1065,1 1080,10 C1095,2 1110,11 1125,0 C1140,12 1155,1 1170,10 C1185,3 1200,9 1215,1 C1230,11 1245,2 1260,10 C1275,0 1290,12 1305,3 C1320,9 1335,1 1350,11 C1365,0 1380,12 1395,2 C1410,10 1425,1 1440,11 C1455,0 1470,12 1485,3 C1500,9 1515,1 1530,10 C1545,2 1560,11 1575,0 C1590,12 1605,1 1620,10 C1635,3 1650,9 1665,1 C1680,11 1695,2 1710,10 C1725,0 1740,12 1755,3 C1770,9 1785,1 1800,11 C1815,0 1830,12 1845,2 C1860,10 1875,1 1890,11 C1905,2 1920,11 1935,3 C1950,9 1965,1 1980,10 L2000,6"
                  stroke="var(--white)"
                  stroke-width="3"
                  fill="none"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  vector-effect="non-scaling-stroke"/>
        </svg>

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
                background-size: cover;
                background-repeat: no-repeat;
                background-position: center center;
            }

            /* page scribble (decorative) */
            .article-edit-page .page-scribble {
                position: absolute;
                left: 0;
                width: 100%;
                height: 8px;
                display: block;
                z-index: 10;
                overflow: visible;
                pointer-events: none;
            }

            .article-edit-page .page-scribble-top { top: -6px; transform: rotate(180deg); }
            .article-edit-page .page-scribble-bottom { bottom: 0; }

            .article-edit-page {
                position: relative;
                width: 85%;
                max-width: 900px;
                margin: 60px auto;
                padding: 28px;
                background-color: var(--black);
                color: var(--white);
                border: 1px solid rgba(255,255,255,0.06);
                border-radius: 10px;
                box-shadow: 0 8px 24px rgba(0,0,0,0.6);
                font-family: 'Roboto', sans-serif;
                overflow: visible;
            }

            .article-edit-page .page-heading {
                font-family: 'Zaza', sans-serif;
                font-size: 2.4rem;
                color: var(--white);
                text-align: center;
                margin: 0 0 18px;
            }

            .article-edit-page form {
                display: grid;
                gap: 12px;
            }

            .article-edit-page .form-row label {
                display: block;
                font-weight: 700;
                margin-bottom: 6px;
                color: var(--white);
            }

            .article-edit-page .form-control {
                width: 100%;
                padding: 10px 12px;
                border-radius: 6px;
                background: rgba(255,255,255,0.03);
                border: 1px solid rgba(255,255,255,0.08);
                color: var(--white);
            }

            .article-edit-page textarea.form-control {
                min-height: 120px;
                resize: vertical;
            }

            .article-edit-page .form-row--center {
                display: flex;
                justify-content: center;
            }

            .article-edit-page .toggle-wrapper {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                color: var(--white);
                font-weight: 700;
                cursor: pointer;
                user-select: none;
                position: relative;
                border-radius: 0.5em;
                padding: 0.125em;
                background-color: var(--black);
                border: 1px solid rgba(255,255,255,0.04);
                box-shadow: none;
                font-size: 1rem;
                white-space: nowrap;
                vertical-align: middle;
            }

            .article-edit-page .toggle-container {
                display: inline-flex;
                align-items: center;
                position: relative;
                border-radius: 0.375em;
                width: 3em;
                height: 1.5em;
                background-color: var(--black);
                transition: background-color .28s linear, border-color .12s ease;
                flex-shrink: 0;
            }

            .article-edit-page .toggle-checkbox {
                appearance: none;
                position: absolute;
                z-index: 1;
                border-radius: inherit;
                width: 100%;
                height: 100%;
                font: inherit;
                opacity: 0;
                cursor: pointer;
            }

            .article-edit-page .toggle-checkbox:checked + .toggle-container {
                background-color: var(--red);
                border-color: var(--red);
            }

            .article-edit-page .toggle-button {
                display: flex;
                justify-content: center;
                align-items: center;
                position: absolute;
                left: 0.0625em;
                top: 50%;
                transform: translateY(-50%);
                border-radius: 0.3125em;
                width: 1.375em;
                height: 1.375em;
                background-color: var(--white);
                box-shadow: 0 2px 6px rgba(0,0,0,0.45), inset 0 .125em .25em rgba(255,255,255,0.6);
                transition: left .28s cubic-bezier(.2,.9,.2,1), transform .12s ease;
            }

            .article-edit-page .toggle-checkbox:checked + .toggle-container > .toggle-button {
                left: 1.5625em;
                transform: translateY(-50%);
            }

            .article-edit-page .checkbox-label-text {
                display: inline-block;
                font-size: 0.95rem;
                color: var(--white);
                opacity: 0.95;
                margin-left: 6px;
                white-space: nowrap;
                line-height: 1;
            }

            .article-edit-page .btn {
                display: inline-block;
                padding: 8px 18px;
                background-color: var(--white);
                color: var(--black);
                text-transform: uppercase;
                font-weight: 600;
                letter-spacing: 1px;
                cursor: pointer;
                border: none;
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

            .article-edit-page .btn:hover {
                background-color: var(--red);
                color: var(--white);
            }

            .article-edit-page .select-wrap {
                position: relative;
                display: block;
                width: 100%;
                border-radius: 8px;
                padding: 3px;
                box-sizing: border-box;
                transition: box-shadow 0.12s ease, border-color 0.12s ease;
            }

            .article-edit-page select.form-control {
                -webkit-appearance: none;
                -moz-appearance: none;
                appearance: none;
                width: 100%;
                padding: 10px 40px 10px 12px;
                border-radius: 6px;
                background: rgba(255,255,255,0.03);
                border: none;
                color: var(--white);
                cursor: pointer;
                box-sizing: border-box;
            }

            .article-edit-page .select-arrow {
                position: absolute;
                right: 12px;
                top: 50%;
                transform: translateY(-50%);
                width: 18px;
                height: 18px;
                pointer-events: none;
                color: rgba(255,255,255,0.9);
                opacity: 0.95;
            }

            .article-edit-page .form-control:focus-visible,
            .article-edit-page input.form-control:focus-visible,
            .article-edit-page textarea.form-control:focus-visible,
            .article-edit-page .select-wrap:focus-within {
                outline: none;
                box-shadow: 0 0 0 3px rgba(162,3,1,0.12);
                border-color: var(--red);
            }

            @media (max-width: 600px) {
                .article-edit-page { padding: 16px; margin: 20px; }
                .article-edit-page .page-heading { font-size: 1.6rem; }
            }
        </style>
    </div>
@endsection
