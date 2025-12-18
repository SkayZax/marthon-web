@extends('layout.app')

@section('title', 'Modifier mon profil')

@section('contenu')

    <h1>Modifier mon profil</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Avatar --}}
        <div>
            <label for="avatar">Avatar</label><br>
            <input type="file" name="avatar" id="avatar" accept="image/*">
            @if($user->avatar)
                <div style="margin-top: 0.5em;">
                    @php
                        if ($user->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar)) {
                            $avatarUrl = asset('storage/' . $user->avatar);
                        } else {
                            $avatarUrl = asset('images/no-profile-picture.png');
                        }
                    @endphp

                    <img src="{{ $avatarUrl }}"
                         alt="Avatar"
                         width="80"
                         height="80"
                         style="border-radius:50%;">

                </div>
            @endif
            @error('avatar')<p style="color:red">{{ $message }}</p>@enderror
        </div>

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
