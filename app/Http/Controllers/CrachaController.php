<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cracha;
use App\Models\Funcionario;

class CrachaController extends Controller
{
    public function index()
    {
        $crachas = Cracha::with('funcionario')->get();
        $funcionarios = Funcionario::whereDoesntHave('cracha')->get();

        return view('crachas.index', [
            'crachas' => $crachas,
            'funcionarios' => $funcionarios,
        ]);
    }

    public function store(Request $request)
    {
        $cracha = new Cracha();
        $cracha->numero = $request->numero;
        $cracha->data_validade = $request->data_validade;
        $cracha->funcionario_id = $request->funcionario_id;
        $cracha->save();

        return redirect('/crachas');
    }

    public function edit(string $id)
    {
        $cracha = Cracha::with('funcionario')->find($id);
        $funcionarios = Funcionario::all();

        return view('crachas.edit', [
            'cracha' => $cracha,
            'funcionarios' => $funcionarios,
        ]);
    }

    public function update(Request $request)
    {
        $cracha = Cracha::find($request->id);
        $cracha->numero = $request->numero;
        $cracha->data_validade = $request->data_validade;
        $cracha->funcionario_id = $request->funcionario_id;
        $cracha->save();

        return redirect('/crachas');
    }

    public function destroy(Request $request)
    {
        Cracha::destroy($request->id);

        return redirect('/crachas');
    }
}
