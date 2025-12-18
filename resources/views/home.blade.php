@php use App\Models\Article; @endphp
@extends("layout.app")
@auth
    @section('title', 'Utilisateur ' . $user->name)
@endauth

@section('contenu')
    <h1>La page de {{ $user->name }}</h1>

    <p>Email : {{ $user->email }}</p>
    <p>Articles publiés : {{ $user->mesArticles->count() }}</p>

    @auth
        @if(auth()->id() !== $user->id)
            <form action="{{ route('user.follow', $user->id) }}" method="POST">
                @csrf

                @if(auth()->user()->suivis->contains($user->id))
                    <button class="btn btn-secondary">
                        Ne plus suivre
                    </button>
                @else
                    <button class="btn btn-primary">
                        Suivre
                    </button>
                @endif
            </form>
        @endif
    @endauth

    <p>
        {{ $user->suivis->count() }} suivis ·
        {{ $user->suiveurs->count() }} abonnés
    </p>
@endsection