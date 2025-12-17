@extends("layout.app")

@section('contenu')

    @foreach($articles as $article)
        <x-article.article-card :article="$article" />

    @endforeach
@endsection

    <h1>Salut la team</h1>

@endsection