@extends('layout.app')

@section('title', 'Créer un article')

@section('contenu')
    <h1>Créer un article</h1>

    <form method="POST" action="{{ route('articles.store') }}">
        @csrf

        <div>
            <label for="titre">Titre</label><br>
            <input id="titre" name="titre" type="text" value="{{ old('titre') }}" required>
        </div>

        <div>
            <label for="resume">Résumé</label><br>
            <textarea id="resume" name="resume" required>{{ old('resume') }}</textarea>
        </div>

        <div>
            <label for="texte">Texte</label><br>
            <textarea id="texte" name="texte" required>{{ old('texte') }}</textarea>
        </div>

        <div>
            <label for="image">Image (URL)</label><br>
            <input
                    id="image"
                    name="image"
                    type="url"
                    value="{{ old('image') }}"
                    placeholder="https://exemple.com/image.jpg"
                    required
            >
        </div>

        <div>
            <label for="media">Audio MP3 (URL directe)</label><br>
            <input
                    id="media"
                    name="media"
                    type="url"
                    value="{{ old('media') }}"
                    placeholder="https://exemple.com/audio/son.mp3"
                    required
            >
        </div>

        <div>
            <label for="rythme_id">Rythme</label><br>
            <select id="rythme_id" name="rythme_id" required>
                <option value="" disabled {{ old('rythme_id') ? '' : 'selected' }}>-- choisir --</option>
                @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}" {{ (string)old('rythme_id') === (string)$rythme->id ? 'selected' : '' }}>
                        {{ $rythme->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="accessibilite_id">Accessibilité</label><br>
            <select id="accessibilite_id" name="accessibilite_id" required>
                <option value="" disabled {{ old('accessibilite_id') ? '' : 'selected' }}>-- choisir --</option>
                @foreach($accessibilites as $accessibilite)
                    <option value="{{ $accessibilite->id }}" {{ (string)old('accessibilite_id') === (string)$accessibilite->id ? 'selected' : '' }}>
                        {{ $accessibilite->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="conclusion_id">Conclusion</label><br>
            <select id="conclusion_id" name="conclusion_id" required>
                <option value="" disabled {{ old('conclusion_id') ? '' : 'selected' }}>-- choisir --</option>
                @foreach($conclusions as $conclusion)
                    <option value="{{ $conclusion->id }}" {{ (string)old('conclusion_id') === (string)$conclusion->id ? 'selected' : '' }}>
                        {{ $conclusion->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>
                <input type="checkbox" name="en_ligne" value="1" {{ old('en_ligne') ? 'checked' : '' }}>
                Mettre en ligne
            </label>
        </div>

        <button type="submit">Enregistrer</button>
    </form>
@endsection