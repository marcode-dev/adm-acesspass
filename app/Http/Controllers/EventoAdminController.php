<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Visitante;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EventoAdminController extends Controller
{
    public function analytics(Evento $evento)
    {
        abort_unless($evento->user_id === auth()->id(), 403);

        $section = 'analytics';
        $visitantes = $evento->visitantes()->with('turma')->get();
        $turmas = $evento->turmas()->withCount(['alunos', 'visitantes'])->get();

        foreach ($turmas as $turma) {
            $turma->alunos_count = ($turma->alunos_count ?? 0) + ($turma->visitantes_count ?? 0);
        }

        $totalVisitantes = $visitantes->count();

        $porHora = $this->buildFluxoPorIntervalos($evento, $visitantes);

        $picoHora = collect($porHora)->sortDesc()->keys()->first();
        $picoEntrada = ($totalVisitantes > 0 && $picoHora) ? $picoHora : '—';

        $ranking = $turmas->sortByDesc('alunos_count')->values();
        $turmaLider = $ranking->first();

        return view('evento.admin', compact('evento', 'visitantes', 'turmas', 'totalVisitantes', 'picoEntrada', 'turmaLider', 'ranking', 'porHora', 'section'));
    }

    private function buildFluxoPorIntervalos(Evento $evento, $visitantes): array
    {
        $inicio = $evento->hora_inicio ? Carbon::createFromFormat('H:i', $evento->hora_inicio) : Carbon::createFromTime(0, 0);
        $fim = $evento->hora_termino ? Carbon::createFromFormat('H:i', $evento->hora_termino) : Carbon::createFromTime(23, 59);

        $inicioMinutos = ($inicio->hour * 60) + $inicio->minute;
        $fimMinutos = ($fim->hour * 60) + $fim->minute;

        $intervalos = [];

        for ($minutos = $inicioMinutos; $minutos <= $fimMinutos; $minutos += 10) {
            $horario = Carbon::createFromTime(0, 0)->addMinutes($minutos);
            $intervalos[$horario->format('H:i')] = 0;
        }

        foreach ($visitantes as $visitante) {
            if (!$visitante->created_at) {
                continue;
            }

            $registroMinutos = ($visitante->created_at->hour * 60) + $visitante->created_at->minute;

            if ($registroMinutos < $inicioMinutos || $registroMinutos > $fimMinutos) {
                continue;
            }

            $bucketMinutos = floor(($registroMinutos - $inicioMinutos) / 10) * 10 + $inicioMinutos;
            $bucketHorario = Carbon::createFromTime(0, 0)->addMinutes($bucketMinutos)->format('H:i');

            if (isset($intervalos[$bucketHorario])) {
                $intervalos[$bucketHorario]++;
            }
        }

        return $intervalos;
    }

    public function pessoas(Evento $evento)
    {
        abort_unless($evento->user_id === auth()->id(), 403);

        $section = 'pessoas';
        $visitantes = $evento->visitantes()->with('turma')->latest()->get();
        $turmas = $evento->turmas()->get();

        return view('evento.admin', compact('evento', 'visitantes', 'turmas', 'section'));
    }

    public function updatePessoa(Request $request, $eventoId, $visitanteId)
    {
        $evento = Evento::findOrFail($eventoId);
        $visitante = Visitante::findOrFail($visitanteId);

        abort_unless($evento->user_id === auth()->id() && $visitante->evento_id === $evento->id, 403);

        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'turma_id' => 'nullable|exists:turmas,id',
        ]);

        $visitante->update($dados);

        return redirect()->route('eventos.admin.pessoas', $evento->id)->with('sucesso', 'Pessoa atualizada com sucesso.');
    }

    public function destroyPessoa($eventoId, $visitanteId)
    {
        $evento = Evento::findOrFail($eventoId);
        $visitante = Visitante::findOrFail($visitanteId);

        abort_unless($evento->user_id === auth()->id() && $visitante->evento_id === $evento->id, 403);

        $visitante->delete();

        return redirect()->route('eventos.admin.pessoas', $evento->id)->with('sucesso', 'Pessoa removida com sucesso.');
    }

    public function configuracoes(Evento $evento)
    {
        abort_unless($evento->user_id === auth()->id(), 403);

        $section = 'configuracoes';

        return view('evento.admin', compact('evento', 'section'));
    }

    public function importar(Evento $evento)
    {
        abort_unless($evento->user_id === auth()->id(), 403);

        $section = 'importar';

        return view('evento.admin', compact('evento', 'section'));
    }
}
