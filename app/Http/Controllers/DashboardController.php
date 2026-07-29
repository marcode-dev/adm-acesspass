<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Evento;
use App\Models\Turma;
use App\Models\Visitante;

class DashboardController extends Controller
{
    public function index()
    {
        $eventos = Evento::where('user_id', auth()->id())->get();
        $turmas = Turma::whereHas('evento', fn ($q) => $q->where('user_id', auth()->id()))->get();
        $alunos = Aluno::whereHas('turma.evento', fn ($q) => $q->where('user_id', auth()->id()))->get();
        $visitantes = Visitante::whereHas('evento', fn ($q) => $q->where('user_id', auth()->id()))->get();

        return view('evento.dashboard-admin', [
            'totalEventos' => $eventos->count(),
            'totalTurmas' => $turmas->count(),
            'totalAlunos' => $alunos->count(),
            'totalVisitantes' => $visitantes->count(),
        ]);
    }
}
