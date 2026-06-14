<?php

namespace Database\Seeders;

use App\Models\Funcionario;
use Illuminate\Database\Seeder;

class FuncionarioSeeder extends Seeder
{
    public function run(): void
    {
        Funcionario::create([
            'nome' => 'Arthur Gregório',
            'cargo' => 'Desenvolvedor',
        ]);
    }
}
