<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turma extends Model
{
    protected $fillable = [
        'nome',
        'evento_id',
    ];

    public function evento()
    {
        return $this->belongsTo(Evento::class);
    }

    public function alunos()
    {
        return $this->hasMany(Aluno::class);
    }

    public function visitantes()
    {
        return $this->hasMany(Visitante::class);
    }
}
