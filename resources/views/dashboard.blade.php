<x-devcard-layout
    pageTitle="Dashboard"
    subtitle="Dashboard Profissional"
    cssFile="dashboard.css"
    active="dashboard">

    <main class="dashboard-container">

        <div class="devcard-profile">
            <div class="profile-avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <div class="profile-info">
                <div class="profile-header">
                    <h2>Arthur Gregório</h2>
                    <span class="level-badge">JÚNIOR</span>
                </div>
                <p class="dev-id">DEV-ID: BR-2026-0001</p>
                <div class="profile-stats">
                    <div class="stat-item">
                        <span class="stat-label">XP</span>
                        <strong>1250</strong>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Avaliação</span>
                        <strong>★★★★☆</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="dashboard-stat-card">
                <div class="stat-icon"><i class="bi bi-lightning-charge-fill"></i></div>
                <div>
                    <span class="card-label">XP TOTAL</span>
                    <h3>1250 XP</h3>
                </div>
            </div>
            <div class="dashboard-stat-card">
                <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
                <div>
                    <span class="card-label">HORAS DE ESTUDO</span>
                    <h3>120h</h3>
                </div>
            </div>
            <div class="dashboard-stat-card">
                <div class="stat-icon"><i class="bi bi-folder-fill"></i></div>
                <div>
                    <span class="card-label">PROJETOS</span>
                    <h3>8</h3>
                </div>
            </div>
            <div class="dashboard-stat-card">
                <div class="stat-icon"><i class="bi bi-mortarboard-fill"></i></div>
                <div>
                    <span class="card-label">CURSOS</span>
                    <h3>12</h3>
                </div>
            </div>
        </div>

        <div class="activity-card">
            <h2><i class="bi bi-activity"></i> Atividades Recentes</h2>
            <div class="activity-list">
                <div class="activity-item">
                    <div class="activity-xp">+100 XP</div>
                    <div class="activity-content">
                        <strong>Projeto CRUD Laravel</strong>
                        <p>Projeto acadêmico publicado.</p>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-xp">+25 XP</div>
                    <div class="activity-content">
                        <strong>Curso HTML Concluído</strong>
                        <p>Certificado registrado.</p>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-xp">+50 XP</div>
                    <div class="activity-content">
                        <strong>Primeiro Commit GitHub</strong>
                        <p>Repositório iniciado.</p>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-xp">+75 XP</div>
                    <div class="activity-content">
                        <strong>Pull Request Aceita</strong>
                        <p>Contribuição aprovada.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="welcome-card">
            <h1>Bem-vindo ao DevCard</h1>
            <p>
                O DevCard é um protótipo de plataforma para acompanhar a evolução
                profissional de desenvolvedores através de um crachá digital gamificado.
            </p>
            <div class="problem-box">
                <strong>Problema do Projeto:</strong>
                <p>
                    "Como um desenvolvedor iniciante pode provar sua evolução profissional
                    antes mesmo de conseguir seu primeiro emprego?"
                </p>
            </div>
        </div>

    </main>

</x-devcard-layout>
