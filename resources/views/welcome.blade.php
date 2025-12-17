@extends("layout.app")

@section('contenu')

    @foreach($articles as $article)
        <x-article.article-card :article="$article" />

    @endforeach

    <h1>Salut la team</h1>

@endsection