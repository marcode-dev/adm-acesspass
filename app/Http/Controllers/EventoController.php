<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Evento;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash; // 🌟 IMPORTANTE: Para validar a senha forte
use Illuminate\Validation\Rules\Password;       // 🌟 IMPORTANTE: Para criptografar a senha

class EventoController extends Controller
{
    public function index()
    {
        // 🔒 FILTRO: Busca APENAS os eventos pertencentes ao usuário logado
        $meusEventos = Evento::where('user_id', auth()->id())->get();

        // Separa os eventos pelos status definidos na sua migration
        $ativos = $meusEventos->where('status', 'ativo');
        $agendados = $meusEventos->where('status', 'agendado');
        $finalizados = $meusEventos->where('status', 'finalizado');

        return view('evento.index', compact('ativos', 'agendados', 'finalizados'));
    }

    public function create()
    {
        return view('evento.create');
    }

    public function show($id)
    {
        $evento = Evento::where('user_id', auth()->id())->findOrFail($id);

        return view('evento.admin', compact('evento'));
    }

    // Passo 1: Salva as informações básicas e envia para a tela de mídia
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'categoria' => 'required|string',
            'data' => 'required|date',
            'hora_inicio' => 'required',
            'hora_termino' => 'required',
            'local' => 'required|string',
            'capacidade' => 'required|integer',

            // 🌟 VALIDAÇÃO DA SENHA FORTE:
            // Exige mínimo de 8 caracteres, letras maiúsculas/minúsculas, números e símbolos
            'senha_evento' => ['required', 'string', Password::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        // 🔒 SEGREDO: Injeta automaticamente o ID do usuário logado nos dados validados
        $dados['user_id'] = auth()->id();

        // 🌟 CRIPTOGRAFIA: Protege a senha do evento antes de salvar no banco SQLite
        $dados['senha_evento'] = Hash::make($request->senha_evento);

        // Cria o evento vinculado ao dono da conta (ainda sem foto)
        $evento = Evento::create($dados);

        // Redireciona para a nova tela de mídia passando o ID do evento criado
        return redirect()->route('eventos.midia', $evento->id);
    }

    // Passo 2: Mostra a tela isolada de Mídia
    public function midia($id)
    {
        // 🔒 SEGURANÇA: Garante que o usuário só acesse a mídia se ele for o dono do evento
        $evento = Evento::where('user_id', auth()->id())->findOrFail($id);

        return view('evento.midia', compact('evento'));
    }

    // Passo 3: Processa o upload da foto e finaliza
    public function storeMidia(Request $request, $id)
    {
        $request->validate([
            'foto' => 'required|image|max:5120',
        ]);

        // 🔒 SEGURANÇA: Só altera a foto se o evento for do usuário logado
        $evento = Evento::where('user_id', auth()->id())->findOrFail($id);

        if ($request->hasFile('foto')) {
            $nomeArquivo = time().'_'.$request->file('foto')->getClientOriginalName();
            $caminho = $request->file('foto')->move(public_path('images/eventos'), $nomeArquivo);
            $evento->foto = 'images/eventos/' . $nomeArquivo;
            $evento->save();
        }

        return redirect()->route('eventos.index')->with('sucesso', 'Evento criado com sucesso!');
    }

    public function admin($id)
    {
        // 🔒 SEGURANÇA: Impede que o usuário administre um evento que não pertence a ele
        $evento = Evento::where('user_id', auth()->id())->findOrFail($id);

        $visitantes = $evento->visitantes()->with('turma')->get();
        $turmas = $evento->turmas()->withCount(['alunos', 'visitantes'])->get();

        foreach ($turmas as $turma) {
            $turma->alunos_count = ($turma->alunos_count ?? 0) + ($turma->visitantes_count ?? 0);
        }

        $totalVisitantes = $visitantes->count();

        $porHora = $this->buildFluxoPorIntervalos($evento, $visitantes);

        $maxCount = count($porHora) ? max($porHora) : 0;
        $picoEntrada = '—';

        if ($totalVisitantes > 0 && $maxCount > 0) {
            $picoEntrada = collect($porHora)
                ->filter(fn ($count) => $count === $maxCount)
                ->keys()
                ->first();
        }

        $ranking = $turmas->sortByDesc('alunos_count')->values();
        $turmaLider = $ranking->first();

        // Retorna a view da página de administração passando os dados do evento
        return view('evento.admin', compact('evento', 'visitantes', 'turmas', 'totalVisitantes', 'picoEntrada', 'turmaLider', 'ranking', 'porHora'));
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
            $entrada = null;

            if (! empty($visitante->entrada)) {
                try {
                    $entrada = Carbon::parse($visitante->entrada);
                } catch (\Exception $e) {
                    $entrada = null;
                }
            }

            if (! $entrada && $visitante->created_at) {
                $entrada = $visitante->created_at;
            }

            if (! $entrada) {
                continue;
            }

            $registroMinutos = ($entrada->hour * 60) + $entrada->minute;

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
}
