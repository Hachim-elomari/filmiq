<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon compte - FilmIQ</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

<div class="auth-container" style="max-width:500px; margin-top:40px;">
    <h2 style="color:#ffca2c; text-align:center; margin-bottom:20px;">
        Mon compte
    </h2>

    {{-- Message succès --}}
    @if(session('success'))
        <p style="color: #28a745; margin-bottom:10px; text-align:center;">
            {{ session('success') }}
        </p>
    @endif

    {{-- Messages d’erreur globaux --}}
    @if($errors->any())
        <p style="color: #ff6b6b; margin-bottom:10px; text-align:center;">
            {{ $errors->first() }}
        </p>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" class="auth-form">
        @csrf

        {{-- Pseudo --}}
        <div class="input-box">
            <label>Pseudo</label>
            <input type="text"
                   name="pseudo"
                   value="{{ old('pseudo', $user->user_pseudo) }}"
                   required>
            @error('pseudo')
                <small style="color:#ff6b6b;">{{ $message }}</small>
            @enderror
        </div>

        {{-- Email (affiché mais non modifiable pour cette version) --}}
        <div class="input-box">
            <label>Email</label>
            <input type="email" value="{{ $user->user_email }}" disabled>
        </div>

        <hr style="margin:15px 0; border-color:#444;">

        <p style="font-size:0.9rem; opacity:0.8; margin-bottom:10px;">
            Pour changer votre mot de passe, remplissez les champs ci-dessous.
        </p>

        {{-- Mot de passe actuel --}}
        <div class="input-box">
            <label>Mot de passe actuel</label>
            <input type="password" name="current_password" placeholder="Obligatoire si vous changez le mot de passe">
            @error('current_password')
                <small style="color:#ff6b6b;">{{ $message }}</small>
            @enderror
        </div>

        {{-- Nouveau mot de passe --}}
        <div class="input-box">
            <label>Nouveau mot de passe</label>
            <input type="password" name="new_password" placeholder="Laisser vide pour ne pas changer">
            @error('new_password')
                <small style="color:#ff6b6b;">{{ $message }}</small>
            @enderror
        </div>

        {{-- Confirmation --}}
        <div class="input-box">
            <label>Confirmer le nouveau mot de passe</label>
            <input type="password" name="new_password_confirmation">
        </div>

        <button type="submit" class="auth-btn">
            Enregistrer les modifications
        </button>

        <p class="auth-link" style="text-align:center; margin-top:15px;">
            <a href="{{ route('home') }}">← Retour à la page d’accueil</a>
        </p>
    </form>
</div>

</body>
</html>
