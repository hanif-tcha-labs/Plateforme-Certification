<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plateforme ENSIAS</title>
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="hold-transition" style="background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);">

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card" style="width: 450px; border-radius: 15px; overflow: hidden;">
        <div class="card-header text-center" style="background: #0f3460; padding: 30px;">
            <h1 style="color: white; font-size: 24px; margin: 0;">
                <i class="fas fa-graduation-cap"></i> Formation ENSIAS
            </h1>
            <p style="color: #a0b4c8; margin-top: 10px;">Formation en ligne</p>
        </div>
        <div class="card-body text-center" style="padding: 40px;">
            <p class="text-muted mb-4">Bienvenue sur la plateforme de formation en ligne de l'ENSIAS</p>
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg btn-block mb-3">
                <i class="fas fa-sign-in-alt"></i> Se connecter
            </a>
            <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg btn-block">
                <i class="fas fa-user-plus"></i> S'inscrire
            </a>
        </div>
        <div class="card-footer text-center text-muted">
            ENSIAS &copy; {{ date('Y') }}
        </div>
    </div>
</div>

<script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
</body>
</html>