@extends('layouts.main')

@section('titulo', 'Alunos')

@section('conteudo')
<div class="max-w-6xl mx-auto py-8 px-4">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Alunos</h1>
            <p class="text-sm text-slate-500">Gerencie os alunos associados às turmas.</p>
        </div>
        <a href="{{ route('alunos.create') }}" class="rounded-xl bg-[#00508f] px-4 py-2 text-white font-semibold">+ Novo aluno</a>
    </div>

    @if (session('sucesso'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('sucesso') }}</div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">Nome</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">Matrícula</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">Turma</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-600">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($alunos as $aluno)
                    <tr>
                        <td class="px-4 py-3 text-sm text-slate-700">{{ $aluno->nome }}</td>
                        <td class="px-4 py-3 text-sm text-slate-700">{{ $aluno->matricula }}</td>
                        <td class="px-4 py-3 text-sm text-slate-700">{{ $aluno->turma->nome }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('alunos.edit', $aluno->id) }}" class="text-sm font-semibold text-[#00508f]">Editar</a>
                            <form action="{{ route('alunos.destroy', $aluno->id) }}" method="POST" class="inline-block ml-3" onsubmit="return confirm('Deseja remover este aluno?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-semibold text-red-600">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-sm text-slate-500">Nenhum aluno cadastrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection