@extends('layout.app')

@section('title', 'Modifier mon profil')

@section('contenu')

    <h1>Modifier mon profil</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')

        {{-- Nom --}}
        <div>
            <label for="name">Nom</label><br>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
            @error('name')<p style="color:red">{{ $message }}</p>@enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email">Email</label><br>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required>
            @error('email')<p style="color:red">{{ $message }}</p>@enderror
        </div>

        {{-- Mot de passe actuel --}}
        <div>
            <label for="current_password">Mot de passe actuel (requis pour changer email ou mot de passe)</label><br>
            <input type="password" name="current_password" id="current_password">
            @error('current_password')<p style="color:red">{{ $message }}</p>@enderror
        </div>

        {{-- Nouveau mot de passe --}}
        <div>
            <label for="password">Nouveau mot de passe (laisser vide si inchangé)</label><br>
            <input type="password" name="password" id="password">
            @error('password')<p style="color:red">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password_confirmation">Confirmer le mot de passe</label><br>
            <input type="password" name="password_confirmation" id="password_confirmation">
        </div>

        <x-bouton type="submit">
            Enregistrer
        </x-bouton>
    </form>

    <hr>

    {{-- Suppression du compte --}}
    <section style="margin-top: 2em; border:1px solid red; padding:1em;">
        <h2 style="color:red;">Supprimer mon compte</h2>
        <p>Attention : cette action est irréversible.</p>

        <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Voulez-vous vraiment supprimer votre compte ?');">
            @csrf
            @method('DELETE')

            <div>
                <label for="password_delete">Mot de passe pour confirmer</label><br>
                <input type="password" name="password" id="password_delete" required>
                @error('password')<p style="color:red">{{ $message }}</p>@enderror
            </div>

            <x-bouton type="submit" variant="danger">
                Supprimer mon compte
            </x-bouton>
        </form>
    </section>

@endsection
