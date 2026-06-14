<x-devcard-layout
    pageTitle="Editar Crachá"
    subtitle="CRUD Crachá"
    cssFile="cracha.css"
    active="crachas">

    <main class="container-page">

        <section class="form-card">
            <h2>Editar Crachá</h2>
            <form action="/crachas/alterar" method="post">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $cracha->id }}">
                <div class="form-group">
                    <label>Número do Crachá</label>
                    <input type="text" name="numero" value="{{ $cracha->numero }}" required>
                </div>
                <div class="form-group">
                    <label>Data de Validade</label>
                    <input type="date" name="data_validade" value="{{ $cracha->data_validade->format('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label>Funcionário</label>
                    <select name="funcionario_id" required>
                        @foreach($funcionarios as $funcionario)
                            <option value="{{ $funcionario->id }}" @if($funcionario->id === $cracha->funcionario_id) selected @endif>
                                {{ $funcionario->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button class="btn-devcard" type="submit">Salvar Alterações</button>
                <a href="/crachas" class="btn-back">Voltar</a>
            </form>
        </section>

    </main>

</x-devcard-layout>
