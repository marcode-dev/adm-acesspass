<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Turma;
use Illuminate\Http\Request;

class TurmaController extends Controller
{
    public function index()
    {
        $eventos = Evento::where('user_id', auth()->id())->get();
        $turmas = Turma::whereHas('evento', fn ($q) => $q->where('user_id', auth()->id()))->get();

        return view('turma.index', compact('turmas', 'eventos'));
    }

    public function create()
    {
        $eventos = Evento::where('user_id', auth()->id())->get();

        return view('turma.create', compact('eventos'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'evento_id' => 'required|exists:eventos,id',
        ]);

        $evento = Evento::where('user_id', auth()->id())->findOrFail($dados['evento_id']);
        $evento->turmas()->create(['nome' => $dados['nome']]);

        return redirect()->route('turmas.index')->with('sucesso', 'Turma cadastrada com sucesso.');
    }

    public function edit(Turma $turma)
    {
        $this->authorizeEvento($turma->evento);
        $eventos = Evento::where('user_id', auth()->id())->get();

        return view('turma.edit', compact('turma', 'eventos'));
    }

    public function update(Request $request, Turma $turma)
    {
        $this->authorizeEvento($turma->evento);
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'evento_id' => 'required|exists:eventos,id',
        ]);

        $turma->update($dados);

        return redirect()->route('turmas.index')->with('sucesso', 'Turma atualizada com sucesso.');
    }

    public function destroy(Turma $turma)
    {
        $this->authorizeEvento($turma->evento);
        $turma->delete();

        return redirect()->route('turmas.index')->with('sucesso', 'Turma removida com sucesso.');
    }

    private function authorizeEvento(Evento $evento): void
    {
        abort_unless($evento->user_id === auth()->id(), 403);
    }
}
