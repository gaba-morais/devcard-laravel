<x-devcard-layout
    pageTitle="Editar Funcionário"
    subtitle="Gestão de Funcionários"
    cssFile="funcionario.css"
    active="funcionarios">

    <main class="funcionario-container">

        <section class="form-card">
            <h2><i class="bi bi-pencil-fill"></i> Editar Funcionário</h2>
            <form action="/funcionarios/alterar" method="post">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $funcionario->id }}">
                <div class="input-group-custom">
                    <label>Nome</label>
                    <input type="text" name="nome" value="{{ $funcionario->nome }}" required>
                </div>
                <div class="input-group-custom">
                    <label>Cargo</label>
                    <input type="text" name="cargo" value="{{ $funcionario->cargo }}" required>
                </div>
                <button type="submit">
                    <i class="bi bi-check-circle-fill"></i>
                    Salvar Alterações
                </button>
                <a href="/funcionarios" class="btn-back">Voltar</a>
            </form>
        </section>

    </main>

</x-devcard-layout>
