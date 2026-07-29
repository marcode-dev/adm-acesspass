<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Evento;
use App\Models\Turma;
use Illuminate\Http\Request;

class AlunoController extends Controller
{
    public function index()
    {
        $eventos = Evento::where('user_id', auth()->id())->get();
        $alunos = Aluno::whereHas('turma.evento', fn ($q) => $q->where('user_id', auth()->id()))->get();

        return view('aluno.index', compact('alunos', 'eventos'));
    }

    public function create()
    {
        $eventos = Evento::where('user_id', auth()->id())->get();
        $turmas = collect();

        return view('aluno.create', compact('eventos', 'turmas'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'matricula' => 'required|string|max:50|unique:alunos,matricula',
            'turma_id' => 'required|exists:turmas,id',
        ]);

        $turma = Turma::findOrFail($dados['turma_id']);
        $this->authorizeEvento($turma->evento);
        $turma->alunos()->create(['nome' => $dados['nome'], 'matricula' => $dados['matricula']]);

        return redirect()->route('alunos.index')->with('sucesso', 'Aluno cadastrado com sucesso.');
    }

    public function edit(Aluno $aluno)
    {
        $this->authorizeEvento($aluno->turma->evento);
        $eventos = Evento::where('user_id', auth()->id())->get();
        $turmas = Turma::where('evento_id', $aluno->turma->evento_id)->get();

        return view('aluno.edit', compact('aluno', 'eventos', 'turmas'));
    }

    public function update(Request $request, Aluno $aluno)
    {
        $this->authorizeEvento($aluno->turma->evento);
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'matricula' => 'required|string|max:50|unique:alunos,matricula,'.$aluno->id,
            'turma_id' => 'required|exists:turmas,id',
        ]);

        $aluno->update($dados);

        return redirect()->route('alunos.index')->with('sucesso', 'Aluno atualizado com sucesso.');
    }

    public function destroy(Aluno $aluno)
    {
        $this->authorizeEvento($aluno->turma->evento);
        $aluno->delete();

        return redirect()->route('alunos.index')->with('sucesso', 'Aluno removido com sucesso.');
    }

    private function authorizeEvento(Evento $evento): void
    {
        abort_unless($evento->user_id === auth()->id(), 403);
    }
}
