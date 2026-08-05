<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitante extends Model
{
    protected $fillable = [
        'nome',
        'cpf',
        'telefone',
        'evento_id',
        'turma_id',
        'entrada',
    ];

    public function evento()
    {
        return $this->belongsTo(Evento::class);
    }

    public function turma()
    {
        return $this->belongsTo(Turma::class);
    }
}
