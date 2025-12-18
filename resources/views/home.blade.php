@php use App\Models\Article; @endphp
@extends("layout.app")
@auth
    @section('title', 'Utilisateur ' . $user->name)
@endauth

@section('contenu')
    <h1>La page de {{ $user->name }}</h1>

    <p>Email : {{ $user->email }}</p>
    <p>Articles publiés : {{ $user->mesArticles->count() }}</p>
@endsection