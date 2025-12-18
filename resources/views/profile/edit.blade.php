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
            <label for="avatar" class="form-label">Avatar</label>
            <div class="avatar-row">
                @if($user->avatar)
                    @php
                        if ($user->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar)) {
                            $avatarUrl = asset('storage/' . $user->avatar);
                        } else {
                            $avatarUrl = asset('images/no-profile-picture.png');
                        }
                    @endphp

                    <img src="{{ $avatarUrl }}" alt="Avatar" class="avatar-edit">

                @endif

                <div class="file-input-wrap">
                    <label for="avatar" class="btn file-btn">Choisir un fichier</label>
                    <span class="file-name" id="avatar-filename">Aucun fichier choisi</span>
                    <input type="file" name="avatar" id="avatar" accept="image/*" class="file-input" onchange="document.getElementById('avatar-filename').textContent = this.files?.[0]?.name || 'Aucun fichier choisi'">
                </div>
            </div>
            @error('avatar')<p style="color:red">{{ $message }}</p>@enderror
        </div>

        {{-- Nom --}}
        <div>
            <label for="name" class="form-label">Nom</label><br>
            <input class="form-input form-input-username" type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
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

    <svg class="page-scribble page-scribble-top" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2000 12" preserveAspectRatio="none">
        <path d="M0,6 C15,0 30,12 45,2 C60,10 75,1 90,11 C105,0 120,12 135,3 C150,9 165,1 180,10 C195,2 210,11 225,0 C240,12 255,1 270,10 C285,3 300,9 315,1 C330,11 345,2 360,10 C375,0 390,12 405,3 C420,9 435,1 450,11 C465,0 480,12 495,2 C510,10 525,1 540,11 C555,0 570,12 585,3 C600,9 615,1 630,10 C645,2 660,11 675,0 C690,12 705,1 720,10 C735,3 750,9 765,1 C780,11 795,2 810,10 C825,0 840,12 855,3 C870,9 885,1 900,11 C915,0 930,12 945,2 C960,10 975,1 990,11 C1005,0 1020,12 1035,3 C1050,9 1065,1 1080,10 C1095,2 1110,11 1125,0 C1140,12 1155,1 1170,10 C1185,3 1200,9 1215,1 C1230,11 1245,2 1260,10 C1275,0 1290,12 1305,3 C1320,9 1335,1 1350,11 C1365,0 1380,12 1395,2 C1410,10 1425,1 1440,11 C1455,0 1470,12 1485,3 C1500,9 1515,1 1530,10 C1545,2 1560,11 1575,0 C1590,12 1605,1 1620,10 C1635,3 1650,9 1665,1 C1680,11 1695,2 1710,10 C1725,0 1740,12 1755,3 C1770,9 1785,1 1800,11 C1815,0 1830,12 1845,2 C1860,10 1875,1 1890,11 C1905,0 1920,12 1935,3 C1950,9 1965,1 1980,10 L2000,6" 
              stroke="var(--white)" 
              stroke-width="3" 
              fill="none" 
              stroke-linecap="round" 
              stroke-linejoin="round"
              vector-effect="non-scaling-stroke"/>
    </svg>

    <svg class="page-scribble page-scribble-bottom" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2000 12" preserveAspectRatio="none">
        <path d="M0,6 C15,0 30,12 45,2 C60,10 75,1 90,11 C105,0 120,12 135,3 C150,9 165,1 180,10 C195,2 210,11 225,0 C240,12 255,1 270,10 C285,3 300,9 315,1 C330,11 345,2 360,10 C375,0 390,12 405,3 C420,9 435,1 450,11 C465,0 480,12 495,2 C510,10 525,1 540,11 C555,0 570,12 585,3 C600,9 615,1 630,10 C645,2 660,11 675,0 C690,12 705,1 720,10 C735,3 750,9 765,1 C780,11 795,2 810,10 C825,0 840,12 855,3 C870,9 885,1 900,11 C915,0 930,12 945,2 C960,10 975,1 990,11 C1005,0 1020,12 1035,3 C1050,9 1065,1 1080,10 C1095,2 1110,11 1125,0 C1140,12 1155,1 1170,10 C1185,3 1200,9 1215,1 C1230,11 1245,2 1260,10 C1275,0 1290,12 1305,3 C1320,9 1335,1 1350,11 C1365,0 1380,12 1395,2 C1410,10 1425,1 1440,11 C1455,0 1470,12 1485,3 C1500,9 1515,1 1530,10 C1545,2 1560,11 1575,0 C1590,12 1605,1 1620,10 C1635,3 1650,9 1665,1 C1680,11 1695,2 1710,10 C1725,0 1740,12 1755,3 C1770,9 1785,1 1800,11 C1815,0 1830,12 1845,2 C1860,10 1875,1 1890,11 C1905,0 1920,12 1935,3 C1950,9 1965,1 1980,10 L2000,6" 
              stroke="var(--white)" 
              stroke-width="3" 
              fill="none" 
              stroke-linecap="round" 
              stroke-linejoin="round"
              vector-effect="non-scaling-stroke"/>
    </svg>
</div>

<style>

@font-face {
    font-family: 'Zaza';
    src: url('{{ asset("fonts/ZazaZipGongh-Regular.ttf") }}') format('truetype');
    font-weight: normal;
    font-style: normal;
}

body {
    background-color: var(--black);
    color: var(--white);
    margin: 0;
    padding: 0;
    font-family: 'Roboto', sans-serif;
    background-image: url('{{ asset("images/Grunge Overlay 32.jpg") }}');
}
.edit-page {
    position: relative;
    width: 86%;
    max-width: 760px;
    margin: 60px auto;
    padding: 28px;
    background-color: var(--black);
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center center;
    color: var(--white);
    border-radius: 10px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.6);
    font-family: 'Roboto', sans-serif;
}

.page-scribble {
    position: absolute;
    left: 0;
    width: 100%;
    height: 8px;
    display: block;
    z-index: 10;
    overflow: visible;
    pointer-events: none;
}

.page-scribble-top { top: -6px; transform: rotate(180deg); }
.page-scribble-bottom { bottom: -6px; }

.edit-title {
    font-family: 'Zaza', sans-serif;
    font-size: 2.4rem;
    text-align: center;
    margin-bottom: 8px;
    font-weight: 700;
}
.avatar-edit {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--black);
    display: inline-block;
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
    font-weight: 700;
    color: var(--white);
}
.muted {
    color: rgba(255,255,255,0.65);
    font-weight: 500;
    font-size: 0.95rem;
}
.form-input {
    display: block;
    width: 100%;
    box-sizing: border-box;
    padding: 12px 14px;
    border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.12);
    background: rgba(255,255,255,0.03);
    color: var(--white);
    font-size: 1rem;
    font-weight: 600;
    transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.12s ease;
    outline: none;
}

.form-input:focus {
    border-color: var(--red);
    box-shadow: 0 8px 28px rgba(162,3,1,0.12);
}

.form-input-username {
    font-size: 1.04rem;
    padding: 14px 16px;
}
.form-input::placeholder { color: rgba(255,255,255,0.45); }

.file-input-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 8px;
}

.file-input-wrap .file-input {
    position: absolute;
    left: -9999px;
    width: 1px;
    height: 1px;
    overflow: hidden;
}

.file-name {
    color: rgba(255,255,255,0.8);
    font-size: 0.95rem;
    max-width: 320px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.file-btn {
    padding: 8px 12px;
    border-radius: 6px;
    font-weight: 700;
    font-size: 0.9rem;
}

.file-btn:focus {
    outline: none;
    box-shadow: 0 0 0 4px rgba(162,3,1,0.12);
}

.avatar-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 8px;
}

.avatar-row .avatar-edit {
    margin-top: 0;
    margin-left: 0;
    width: 80px;
    height: 80px;
}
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
    border-radius: 0;
    background-color: var(--white);
    color: var(--black);
    border: none;
    text-transform: uppercase;
    letter-spacing: 1px;
    cursor: pointer;
    position: relative;
    clip-path: polygon(
        0% 12%, 2% 0%, 5% 8%, 8% 3%, 12% 0%, 15% 10%, 18% 2%, 22% 0%, 25% 8%, 28% 5%,
        32% 0%, 35% 12%, 38% 3%, 42% 0%, 45% 10%, 48% 5%, 52% 0%, 55% 8%, 58% 3%,
        62% 0%, 65% 12%, 68% 5%, 72% 0%, 75% 10%, 78% 2%, 82% 0%, 85% 8%, 88% 5%,
        92% 0%, 95% 12%, 98% 3%, 100% 0%, 100% 100%, 98% 97%, 95% 100%, 92% 92%, 88% 100%,
        85% 95%, 82% 100%, 78% 90%, 75% 100%, 72% 95%, 68% 100%, 65% 88%, 62% 100%, 58% 92%,
        55% 100%, 52% 90%, 48% 100%, 45% 95%, 42% 100%, 38% 88%, 35% 100%, 32% 92%, 28% 100%,
        25% 90%, 22% 100%, 18% 95%, 15% 100%, 12% 88%, 8% 100%, 5% 92%, 2% 100%, 0% 95%
    );
}
.btn:hover {
    background-color: var(--red);
    color: var(--white);
    border-color: var(--red);
}
.btn-danger {
    background: var(--red);
    color: var(--white);
    border-color: var(--red);
    transition: transform 0.12s ease, box-shadow 0.18s ease, filter 0.12s ease;
    clip-path: polygon(
        0% 12%, 2% 0%, 5% 8%, 8% 3%, 12% 0%, 15% 10%, 18% 2%, 22% 0%, 25% 8%, 28% 5%,
        32% 0%, 35% 12%, 38% 3%, 42% 0%, 45% 10%, 48% 5%, 52% 0%, 55% 8%, 58% 3%,
        62% 0%, 65% 12%, 68% 5%, 72% 0%, 75% 10%, 78% 2%, 82% 0%, 85% 8%, 88% 5%,
        92% 0%, 95% 12%, 98% 3%, 100% 0%, 100% 100%, 98% 97%, 95% 100%, 92% 92%, 88% 100%,
        85% 95%, 82% 100%, 78% 90%, 75% 100%, 72% 95%, 68% 100%, 65% 88%, 62% 100%, 58% 92%,
        55% 100%, 52% 90%, 48% 100%, 45% 95%, 42% 100%, 38% 88%, 35% 100%, 32% 92%, 28% 100%,
        25% 90%, 22% 100%, 18% 95%, 15% 100%, 12% 88%, 8% 100%, 5% 92%, 2% 100%, 0% 95%
    );
}

.btn-danger:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(162,3,1,0.18);
    filter: none;
    background-color: var(--white);
    color: var(--black);
    border-color: var(--white);
}

.btn-danger:focus-visible {
    outline: none;
    box-shadow: 0 0 0 4px rgba(162,3,1,0.12);
}
.divider {
    width: 100px;
    height: 4px;
    background: linear-gradient(90deg, #7f1d1d, transparent);
    margin: 16px auto 24px;
    border-radius: 2px;
    box-shadow: 0 0 20px rgba(127, 29, 29, 0.5);
    display: block;
}
.danger-section {
    border: 1px solid rgba(255,0,0,0.12);
    padding: 14px;
    border-radius: 8px;
    margin-top: 18px;
}
.danger-title {
    color: var(--red);
    font-size: 1.15rem;
    margin-bottom: 4px;
    font-weight: 700;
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
