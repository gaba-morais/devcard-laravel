<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevCard - {{ $pageTitle }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @isset($cssFile)
        <link rel="stylesheet" href="{{ asset('css/' . $cssFile) }}">
    @endisset
</head>
<body>

    <header class="topbar">
        <div class="logo-area">
            <div class="logo-icon">&lt;/&gt;</div>
            <div>
                <h2 class="logo-title">DEV<span>CARD</span></h2>
                <small>{{ $subtitle }}</small>
            </div>
        </div>
        <div class="user-area">
            <i class="bi bi-person-circle"></i>
            <span>{{ Auth::user()->name }}</span>
        </div>
    </header>

    <nav class="navbar-devcard">
        <a href="/dashboard" @if($active === 'dashboard') class="active" @endif>
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
        <a href="/perfil" @if($active === 'perfil') class="active" @endif>
            <i class="bi bi-person-fill"></i> Meu Perfil
        </a>
        <a href="/meudevcard" @if($active === 'meudevcard') class="active" @endif>
            <i class="bi bi-person-vcard-fill"></i> Meu DevCard
        </a>
        <a href="/funcionarios" @if($active === 'funcionarios') class="active" @endif>
            <i class="bi bi-people-fill"></i> Funcionários
        </a>
        <a href="/crachas" @if($active === 'crachas') class="active" @endif>
            <i class="bi bi-credit-card-fill"></i> Crachás
        </a>
        <a href="/admin" @if($active === 'admin') class="active" @endif>
            <i class="bi bi-shield-lock-fill"></i> Painel ADM
        </a>
        <a href="/logout">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>

    {{ $slot }}

</body>
</html>
