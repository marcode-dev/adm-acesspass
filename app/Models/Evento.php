<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    use HasFactory;

    // Define o nome da tabela no banco
    protected $table = 'eventos';

    // CAMPOS PERMITIDOS: Diz ao Laravel o que pode ser preenchido em massa
    protected $fillable = [
        'user_id',       // Vincula o evento ao criador
        'nome',
        'categoria',
        'data',
        'hora_inicio',
        'hora_termino',
        'local',
        'capacidade',
        'foto',
        'senha_evento',  // 🌟 ADICIONADO: Permite salvar a senha forte criptografada
    ];

    /**
     * Cria uma relação indicando que este Evento pertence a um Usuário.
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function turmas()
    {
        return $this->hasMany(Turma::class);
    }

    public function alunos()
    {
        return $this->hasManyThrough(Aluno::class, Turma::class);
    }

    public function visitantes()
    {
        return $this->hasMany(Visitante::class);
    }
}
