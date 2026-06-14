<?php

namespace Database\Seeders;

use App\Models\Cracha;
use Illuminate\Database\Seeder;

class CrachaSeeder extends Seeder
{
    public function run(): void
    {
        Cracha::create([
            'numero' => '000001',
            'data_validade' => '2027-01-01',
            'funcionario_id' => 1,
        ]);
    }
}
