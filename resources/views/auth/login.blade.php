@extends("layout.app")

@section('contenu')

    <form action="{{route("login")}}" method="post">
        @csrf
        <input type="email" name="email" required placeholder="Email" /><br />
        <input type="password" name="password" required placeholder="password" /><br />
        Remember me<input type="checkbox" name="remember"   /><br />
        <x-bouton type="submit" variant="primary">Se connecter</x-bouton>
    </form>
@endsection