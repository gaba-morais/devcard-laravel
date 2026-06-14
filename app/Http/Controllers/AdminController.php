<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use App\Models\Cracha;

class AdminController extends Controller
{
    public function index()
    {
        $totalFuncionarios = Funcionario::count();
        $totalCrachas = Cracha::count();

        return view('admin', [
            'totalFuncionarios' => $totalFuncionarios,
            'totalCrachas' => $totalCrachas,
            'totalVerificados' => $totalCrachas,
            'totalPendentes' => max(0, $totalFuncionarios - $totalCrachas),
        ]);
    }
}
