<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Visitante;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class ImportacaoController extends Controller
{
    public function index()
    {
        $eventos = Evento::where('user_id', auth()->id())->get();

        return view('evento.importacao', compact('eventos'));
    }

    public function importar(Request $request)
    {
        $request->validate([
            'evento_id' => 'required|exists:eventos,id',
            'arquivo' => ['required', 'file', 'mimes:csv,txt,json'],
        ]);

        $evento = Evento::where('user_id', auth()->id())->findOrFail($request->evento_id);
        $arquivo = $request->file('arquivo');

        $resultado = $this->importarVisitantes($arquivo, $evento->id);

        return back()->with('sucesso', sprintf('Importação concluída: %d importados, %d ignorados.', $resultado['importados'], $resultado['ignorados']));
    }

    public function importarVisitantes(UploadedFile $arquivo, int $eventoId): array
    {
        $extensao = strtolower($arquivo->getClientOriginalExtension());

        if ($extensao === 'json') {
            return $this->importarVisitantesFromJson($arquivo, $eventoId);
        }

        return $this->importarVisitantesFromCsv($arquivo, $eventoId);
    }

    public function importarVisitantesFromCsv(UploadedFile $arquivo, int $eventoId): array
    {
        $evento = Evento::findOrFail($eventoId);
        $linhas = file($arquivo->getRealPath());

        if ($linhas === false || count($linhas) < 2) {
            return ['importados' => 0, 'ignorados' => 0, 'invalidos' => 0];
        }

        $linhas = array_map('trim', $linhas);
        $header = array_shift($linhas);
        $colunas = $this->normalizarHeader($header);

        $importados = 0;
        $ignorados = 0;
        $invalidos = 0;

        foreach ($linhas as $linha) {
            if ($linha === '') {
                continue;
            }

            $dados = str_getcsv($linha);
            $dadosMapeados = $this->mapearDados($colunas, $dados);
            $nome = trim($dadosMapeados['nome'] ?? '');
            $turmaNome = trim($dadosMapeados['turma'] ?? '');
            $telefone = trim($dadosMapeados['telefone'] ?? '');
            $entrada = trim($dadosMapeados['entrada'] ?? '');

            if ($nome === '' || $turmaNome === '') {
                $invalidos++;

                continue;
            }

            $turma = $evento->turmas()->firstOrCreate(['nome' => $turmaNome]);
            $visitante = Visitante::firstOrCreate(
                [
                    'evento_id' => $evento->id,
                    'nome' => $nome,
                    'turma_id' => $turma->id,
                ],
                [
                    'telefone' => $telefone,
                    'entrada' => $entrada ?: null,
                ]
            );

            if (! $visitante->wasRecentlyCreated && $entrada && ! $visitante->entrada) {
                $visitante->update(['entrada' => $entrada]);
            }

            if ($visitante->wasRecentlyCreated) {
                $importados++;
            } else {
                $ignorados++;
            }
        }

        return ['importados' => $importados, 'ignorados' => $ignorados, 'invalidos' => $invalidos];
    }

    public function importarVisitantesFromJson(UploadedFile $arquivo, int $eventoId): array
    {
        $evento = Evento::findOrFail($eventoId);
        $conteudo = file_get_contents($arquivo->getRealPath());
        $dados = json_decode($conteudo, true);

        if (! is_array($dados)) {
            return ['importados' => 0, 'ignorados' => 0, 'invalidos' => 0];
        }

        $importados = 0;
        $ignorados = 0;
        $invalidos = 0;

        foreach ($dados as $item) {
            if (! is_array($item)) {
                $invalidos++;

                continue;
            }

            $nome = trim((string) ($item['nome'] ?? $item['name'] ?? ''));
            $turmaNome = trim((string) ($item['curso'] ?? $item['turma'] ?? $item['class'] ?? ''));
            $telefone = trim((string) ($item['telefone'] ?? $item['celular'] ?? ''));
            $entrada = trim((string) ($item['entrada'] ?? $item['entry'] ?? ''));

            if ($nome === '' || $turmaNome === '') {
                $invalidos++;

                continue;
            }

            $turma = $evento->turmas()->firstOrCreate(['nome' => $turmaNome]);
            $visitante = Visitante::firstOrCreate(
                [
                    'evento_id' => $evento->id,
                    'nome' => $nome,
                    'turma_id' => $turma->id,
                ],
                [
                    'telefone' => $telefone,
                    'entrada' => $entrada ?: null,
                ]
            );

            if (! $visitante->wasRecentlyCreated && $entrada && ! $visitante->entrada) {
                $visitante->update(['entrada' => $entrada]);
            }

            if ($visitante->wasRecentlyCreated) {
                $importados++;
            } else {
                $ignorados++;
            }
        }

        return ['importados' => $importados, 'ignorados' => $ignorados, 'invalidos' => $invalidos];
    }

    private function normalizarHeader(string $header): array
    {
        $header = str_replace([';', ','], ['|', '|'], $header);
        $partes = array_map(fn ($item) => strtolower(trim($item)), explode('|', $header));

        return array_values(array_filter($partes, fn ($item) => $item !== ''));
    }

    private function mapearDados(array $colunas, array $dados): array
    {
        $resultado = [];

        foreach ($colunas as $index => $coluna) {
            $valor = $dados[$index] ?? '';
            if (str_contains($coluna, 'nome')) {
                $resultado['nome'] = $valor;
            } elseif (str_contains($coluna, 'turma')) {
                $resultado['turma'] = $valor;
            } elseif (str_contains($coluna, 'telefone')) {
                $resultado['telefone'] = $valor;
            } elseif (str_contains($coluna, 'entrada') || str_contains($coluna, 'entry')) {
                $resultado['entrada'] = $valor;
            }
        }

        return $resultado;
    }
}
