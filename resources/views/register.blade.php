<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

<div class="auth-container">
    <h2 style="color: #ffca2c;">Inscription</h2>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div style="color:red; margin-bottom:10px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('register.post') }}" method="POST" class="auth-form">
        @csrf

        <div class="input-box">
            <label>Nom d'utilisateur</label>
            <input type="text" name="username" placeholder="Choisissez un pseudo" value="{{ old('username') }}" required>
        </div>

        <div class="input-box">
            <label>Email</label>
            <input type="email" name="email" placeholder="Votre email" value="{{ old('email') }}" required>
        </div>

        <div class="input-box">
            <label>Mot de passe</label>
            <input type="password" name="password" placeholder="Votre mot de passe" required>
        </div>

        <button type="submit" class="auth-btn">Créer un compte</button>

        <p class="auth-link">
            Déjà inscrit ? <a href="{{ route('login') }}">Connectez-vous</a>
        </p>
    </form>
</div>

</body>
</html>
