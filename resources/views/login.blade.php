<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevCard - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <a href="/devnote" class="devnote-button">
        <i class="bi bi-journal-bookmark-fill"></i>
    </a>

    <div class="container-fluid login-page">
        <div class="row min-vh-100">

            <div class="col-lg-6 d-flex justify-content-center align-items-center">
                <div class="devcard">
                    <div class="card-brand">
                        <span class="dev">DEV</span>
                        <span class="card-text">CARD</span>
                    </div>

                    <div class="avatar">
                        <div class="avatar-icon">
                            <i class="bi bi-person-fill"></i>
                        </div>
                    </div>

                    <p class="restricted">
                        <i class="bi bi-lock-fill"></i>
                        ACESSO RESTRITO
                    </p>

                    <div class="card-info">
                        <div class="info-row">
                            <span>DEV-ID</span>
                            <strong>BR-2026-0001</strong>
                        </div>
                        <div class="info-row">
                            <span>STATUS</span>
                            <strong class="verified">
                                <i class="bi bi-patch-check-fill"></i>
                                VERIFICADO
                            </strong>
                        </div>
                    </div>

                    <form action="/login" method="post">
                        @csrf
                        @if($errors->any())
                            <div style="color:#ff6b6b; margin-bottom:10px; font-size:0.85rem;">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <input type="email" name="email" class="form-control custom-input" placeholder="E-mail" required>
                        <input type="password" name="password" class="form-control custom-input" placeholder="Password" required>

                        <button type="submit" class="btn btn-devcard">
                            <i class="bi bi-box-arrow-in-right"></i>
                            ACESSAR
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-6 info-panel">
                <div class="content">
                    <div class="hero-logo">
                        <div class="hero-icon">&lt;/&gt;</div>
                        <div>
                            <h2 class="hero-title">DEV<span>CARD</span></h2>
                            <p class="hero-subtitle">Sua jornada começa aqui.</p>
                        </div>
                    </div>

                    <div class="separator"></div>

                    <h1>
                        O crachá digital do
                        <span>desenvolvedor moderno.</span>
                    </h1>

                    <p>
                        Mostre sua evolução, conquistas e habilidades comprovadas em um só lugar.
                        <br><br>
                        Construa sua reputação profissional e prepare-se para futuras oportunidades no mercado de tecnologia.
                    </p>

                    <div class="feature">
                        <div class="feature-icon">
                            <i class="bi bi-bar-chart-line"></i>
                        </div>
                        <div>
                            <h4>Evolução Real</h4>
                            <p>Registre aprendizado, cursos, projetos e experiências.</p>
                        </div>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <h4>Verificável</h4>
                            <p>Conquistas registradas com transparência e credibilidade.</p>
                        </div>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <div>
                            <h4>Conexões</h4>
                            <p>Aproxime-se de empresas e oportunidades reais.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
