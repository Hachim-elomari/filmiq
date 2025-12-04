<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

<div class="auth-container">
    <h2 style="color: #ffca2c;">Connexion</h2>

    <form action="{{ route('login.post') }}" method="POST" class="auth-form">
        @csrf

        <div class="input-box">
            <label>Email</label>
            <input type="email" name="email" placeholder="Votre email" required>
        </div>

        <div class="input-box">
            <label>Mot de passe</label>
            <input type="password" name="password" placeholder="Votre mot de passe" required>
        </div>

        <button type="submit" class="auth-btn">Se connecter</button>

        <p class="auth-link">
            Pas encore de compte ? <a href="/register">Inscrivez-vous</a>
        </p>
    </form>
</div>

</body>
</html>
