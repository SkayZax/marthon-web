@extends('layout.app')

@section('title', 'Modifier un article')

@section('contenu')
    <h1>Modifier l'article</h1>

    <form action="{{ route('articles.update', $article->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="titre">Titre</label>
            <input type="text" name="titre" id="titre" value="{{ old('titre', $article->titre) }}">
            @error('titre')<p style="color:red;">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="resume">Résumé</label>
            <textarea name="resume" id="resume">{{ old('resume', $article->resume) }}</textarea>
            @error('resume')<p style="color:red;">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="texte">Contenu</label>
            <textarea name="texte" id="texte">{{ old('texte', $article->texte) }}</textarea>
            @error('texte')<p style="color:red;">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="image">Image (URL)</label>
            <input type="text" name="image" id="image" value="{{ old('image', $article->image) }}">
            @error('image')<p style="color:red;">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="media">Média (audio / vidéo URL)</label>
            <input type="text" name="media" id="media" value="{{ old('media', $article->media) }}">
            @error('media')<p style="color:red;">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="rythme_id">Rythme</label>
            <select name="rythme_id" id="rythme_id">
                @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}" @selected(old('rythme_id', $article->rythme_id) == $rythme->id)>{{ $rythme->texte }}</option>
                @endforeach
            </select>
            @error('rythme_id')<p style="color:red;">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="accessibilite_id">Accessibilité</label>
            <select name="accessibilite_id" id="accessibilite_id">
                @foreach($accessibilites as $accessibilite)
                    <option value="{{ $accessibilite->id }}" @selected(old('accessibilite_id', $article->accessibilite_id) == $accessibilite->id)>{{ $accessibilite->texte }}</option>
                @endforeach
            </select>
            @error('accessibilite_id')<p style="color:red;">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="conclusion_id">Conclusion</label>
            <select name="conclusion_id" id="conclusion_id">
                @foreach($conclusions as $conclusion)
                    <option value="{{ $conclusion->id }}" @selected(old('conclusion_id', $article->conclusion_id) == $conclusion->id)>{{ $conclusion->texte }}</option>
                @endforeach
            </select>
            @error('conclusion_id')<p style="color:red;">{{ $message }}</p>@enderror
        </div>

        <div>
            <label>
                <input type="checkbox" name="en_ligne" value="1" @checked(old('en_ligne', $article->en_ligne))>
                Mettre en ligne
            </label>
        </div>

        <button type="submit">Mettre à jour</button>
    </form>

    <p>
        <a href="{{ route('articles.show', $article->id) }}">Retour à l'article</a>
    </p>
@endsection
