<x-devcard-layout
    pageTitle="Crachás"
    subtitle="CRUD Crachá"
    cssFile="cracha.css"
    active="crachas">

    <main class="container-page">

        <section class="form-card">
            <h2>Cadastro de Crachá</h2>
            <form action="/crachas/salvar" method="post">
                @csrf
                <div class="form-group">
                    <label>Número do Crachá</label>
                    <input type="text" name="numero" placeholder="000001" required>
                </div>
                <div class="form-group">
                    <label>Data de Validade</label>
                    <input type="date" name="data_validade" required>
                </div>
                <div class="form-group">
                    <label>Funcionário</label>
                    <select name="funcionario_id" required>
                        @foreach($funcionarios as $funcionario)
                            <option value="{{ $funcionario->id }}">{{ $funcionario->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn-devcard" type="submit">Cadastrar Crachá</button>
            </form>
        </section>

        <section class="table-card">
            <h2>Crachás Cadastrados</h2>
            <table>
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Validade</th>
                        <th>Funcionário</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($crachas as $cracha)
                    <tr>
                        <td>{{ $cracha->numero }}</td>
                        <td>{{ $cracha->data_validade->format('d/m/Y') }}</td>
                        <td>{{ $cracha->funcionario->nome }}</td>
                        <td class="actions-cell">
                            <a href="/crachas/editar/{{ $cracha->id }}" class="btn-edit">
                                <i class="bi bi-pencil-fill"></i> Editar
                            </a>
                            <form action="/crachas/excluir" method="post" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="id" value="{{ $cracha->id }}">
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
