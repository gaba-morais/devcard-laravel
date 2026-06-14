<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Funcionario;

class FuncionarioController extends Controller
{
    public function index()
    {
        $funcionarios = Funcionario::all();

        return view('funcionarios.index', ['funcionarios' => $funcionarios]);
    }

    public function store(Request $request)
    {
        $funcionario = new Funcionario();
        $funcionario->nome = $request->nome;
        $funcionario->cargo = $request->cargo;
        $funcionario->save();

        return redirect('/funcionarios');
    }

    public function edit(string $id)
    {
        $funcionario = Funcionario::find($id);

        return view('funcionarios.edit', ['funcionario' => $funcionario]);
    }

    public function update(Request $request)
    {
        $funcionario = Funcionario::find($request->id);
        $funcionario->nome = $request->nome;
        $funcionario->cargo = $request->cargo;
        $funcionario->save();

        return redirect('/funcionarios');
    }

    public function destroy(Request $request)
    {
        Funcionario::destroy($request->id);

        return redirect('/funcionarios');
    }
}
