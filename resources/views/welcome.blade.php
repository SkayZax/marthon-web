@extends("layout.app")

@section('contenu')

    @foreach($articles as $article)
        <x-article.article-card :article="$article" />

    @endforeach
<<<<<<< HEAD
=======

>>>>>>> 321ad63ad4f98911d5a3a98a0e005475589890d5
@endsection