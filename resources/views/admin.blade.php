<x-devcard-layout
    pageTitle="Painel ADM"
    subtitle="Painel Administrativo"
    cssFile="admin.css"
    active="admin">

    <main class="container-page">

        <section class="stats-grid">
            <div class="stat-card">
                <i class="bi bi-people-fill"></i>
                <h2>{{ $totalFuncionarios }}</h2>
                <p>Funcionários</p>
            </div>
            <div class="stat-card">
                <i class="bi bi-credit-card-fill"></i>
                <h2>{{ $totalCrachas }}</h2>
                <p>Crachás</p>
            </div>
            <div class="stat-card">
                <i class="bi bi-patch-check-fill"></i>
                <h2>{{ $totalVerificados }}</h2>
                <p>Verificados</p>
            </div>
            <div class="stat-card">
                <i class="bi bi-clock-history"></i>
                <h2>{{ $totalPendentes }}</h2>
                <p>Pendentes</p>
            </div>
        </section>

        <section class="admin-card">
            <h2>Ações Administrativas</h2>
            <div class="actions-grid">
                <a href="/funcionarios" class="btn-admin-link">Gerenciar Funcionários</a>
                <a href="/crachas" class="btn-admin-link">Gerenciar Crachás</a>
                <button>Emitir Credenciais</button>
                <button>Relatórios</button>
                <button>Configurações</button>
            </div>
        </section>

        <section class="relationship-card">
            <h2>Relacionamento Implementado</h2>
            <div class="relationship-box">
                <h3>Funcionário (1) ↔ (1) Crachá</h3>
                <p>Cada funcionário possui apenas um crachá.</p>
                <p>Cada crachá pertence a apenas um funcionário.</p>
                <p>Relacionamento obrigatório do Grupo 3 implementado.</p>
            </div>
        </section>

    </main>

</x-devcard-layout>
