@php use App\Models\Article; @endphp
@extends("layout.app")
@section('title', 'Utilisateur ' . $user->name)

@section('contenu')
    La page d'un utilisateur

@endsection
