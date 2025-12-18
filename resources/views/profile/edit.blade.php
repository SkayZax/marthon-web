@extends('layout.app')

@section('title', 'Modifier mon profil')

@section('contenu')

<div class="edit-page">
    <h1 class="edit-title">Modifier mon profil</h1>

    @if(session('success'))
        <p class="flash-success">{{ session('success') }}</p>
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

        <div class="form-row">
            <label for="email" class="form-label">Email</label>
            <input class="form-input" type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required>
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-row">
            <label for="current_password" class="form-label">Mot de passe actuel <span class="muted">(requis pour changer email ou mot de passe)</span></label>
            <input class="form-input" type="password" name="current_password" id="current_password">
            @error('current_password')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-row">
            <label for="password" class="form-label">Nouveau mot de passe <span class="muted">(laisser vide si inchangé)</span></label>
            <input class="form-input" type="password" name="password" id="password">
            @error('password')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-row">
            <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
            <input class="form-input" type="password" name="password_confirmation" id="password_confirmation">
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Enregistrer</button>
        </div>
    </form>

    <div class="divider"></div>

    <section class="danger-section">
        <h2 class="danger-title">Supprimer mon compte</h2>
        <p class="danger-note">Attention : cette action est irréversible.</p>

        <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Voulez-vous vraiment supprimer votre compte ?');">
            @csrf
            @method('DELETE')

            <div class="form-row">
                <label for="password_delete" class="form-label">Mot de passe pour confirmer</label>
                <input class="form-input" type="password" name="password" id="password_delete" required>
                @error('password')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-actions">
                <button class="btn btn-danger" type="submit">Supprimer mon compte</button>
            </div>
        </form>
    </section>
</div>

<style>
.edit-page {
    width: 86%;
    max-width: 760px;
    margin: 60px auto;
    padding: 28px;
    background-color: var(--black);
    color: var(--white);
    border-radius: 10px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.6);
    font-family: 'Roboto', sans-serif;
}
.edit-title {
    font-family: 'Zaza', sans-serif;
    font-size: 2.4rem;
    text-align: center;
    margin-bottom: 8px;
}
.flash-success {
    color: #68bb59;
    text-align: center;
    margin-top: 6px;
}
.edit-form {
    margin-top: 18px;
}
.form-row {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 12px;
}
.form-label {
    font-weight: 600;
    color: var(--white);
}
.muted {
    color: rgba(255,255,255,0.65);
    font-weight: 500;
    font-size: 0.95rem;
}
.form-input {
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid rgba(255,255,255,0.12);
    background: rgba(255,255,255,0.03);
    color: var(--white);
    font-size: 1rem;
}
.form-input::placeholder { color: rgba(255,255,255,0.45); }
.form-error {
    color: var(--red);
    margin: 6px 0 0;
    font-size: 0.95rem;
}
.form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-start;
    margin-top: 10px;
}
.btn {
    padding: 8px 16px;
    border-radius: 6px;
    border: 1px solid var(--white);
    background: transparent;
    color: var(--white);
    text-transform: uppercase;
    letter-spacing: 1px;
    cursor: pointer;
}
.btn-primary:hover { background: var(--red); border-color: var(--red); }
.btn-danger {
    background: var(--red);
    color: var(--white);
    border-color: var(--red);
}
.divider {
    height: 1px;
    background: rgba(255,255,255,0.06);
    margin: 20px 0;
}
.danger-section {
    border: 1px solid rgba(255,0,0,0.12);
    padding: 14px;
    border-radius: 8px;
}
.danger-title {
    color: var(--red);
    font-size: 1.15rem;
    margin-bottom: 4px;
}
.danger-note {
    color: rgba(255,255,255,0.85);
    margin-bottom: 12px;
}
@media (max-width:600px) {
    .edit-page { padding: 16px; margin: 24px auto; }
    .edit-title { font-size: 1.6rem; }
}
</style>

@endsection
