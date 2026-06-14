<x-devcard-layout
    pageTitle="Funcionários"
    subtitle="Gestão de Funcionários"
    cssFile="funcionario.css"
    active="funcionarios">

    <main class="funcionario-container">

        <section class="form-card">
            <h2><i class="bi bi-person-plus-fill"></i> Cadastrar Funcionário</h2>
            <form action="/funcionarios/salvar" method="post">
                @csrf
                <div class="input-group-custom">
                    <label>Nome</label>
                    <input type="text" name="nome" placeholder="Digite o nome do funcionário" required>
                </div>
                <div class="input-group-custom">
                    <label>Cargo</label>
                    <input type="text" name="cargo" placeholder="Digite o cargo" required>
                </div>
                <button type="submit">
                    <i class="bi bi-plus-circle-fill"></i>
                    Cadastrar Funcionário
                </button>
            </form>
        </section>

        <section class="table-card">
            <h2><i class="bi bi-people-fill"></i> Funcionários Cadastrados</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Cargo</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($funcionarios as $funcionario)
                    <tr>
                        <td>{{ $funcionario->id }}</td>
                        <td>{{ $funcionario->nome }}</td>
                        <td>{{ $funcionario->cargo }}</td>
                        <td class="actions-cell">
                            <a href="/funcionarios/editar/{{ $funcionario->id }}" class="btn-edit">
                                <i class="bi bi-pencil-fill"></i> Editar
                            </a>
                            <form action="/funcionarios/excluir" method="post" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="id" value="{{ $funcionario->id }}">
                                <button type="submit" class="btn-delete">
                                    <i class="bi bi-trash-fill"></i> Excluir
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

    </main>

</x-devcard-layout>
