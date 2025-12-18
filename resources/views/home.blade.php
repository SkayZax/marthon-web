@php use App\Models\Article; @endphp

@extends('layout.app')

@section('title', 'Utilisateur ' . $user->name)

@section('contenu')

    <h1>La page de {{ $user->name }}</h1>

    <p>Email : {{ $user->email }}</p>

    <p>
        Articles publiés :
        <strong>{{ $user->mesArticles->count() }}</strong>
    </p>

    <p>
        <strong>{{ $user->suivis->count() }}</strong> suivis ·
        <strong>{{ $user->suiveurs->count() }}</strong> abonnés
    </p>

    @auth
        @if(auth()->id() !== $user->id)
            <form action="{{ route('user.follow', $user->id) }}" method="POST">
                @csrf

                <button class="btn {{ auth()->user()->suivis->contains($user->id) ? 'btn-secondary' : 'btn-primary' }}">
                    {{ auth()->user()->suivis->contains($user->id) ? 'Ne plus suivre' : 'Suivre' }}
                </button>
            </form>
        @endif
    @endauth

@endsection