<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Funcionario extends Model
{
    protected $fillable = [
        'nome',
        'cargo',
    ];

    public function cracha(): HasOne
    {
        return $this->hasOne(Cracha::class);
    }
}
