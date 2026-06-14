<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cracha extends Model
{
    protected $fillable = [
        'numero',
        'data_validade',
        'funcionario_id',
    ];

    protected function casts(): array
    {
        return [
            'data_validade' => 'date',
        ];
    }

    public function funcionario(): BelongsTo
    {
        return $this->belongsTo(Funcionario::class);
    }
}
