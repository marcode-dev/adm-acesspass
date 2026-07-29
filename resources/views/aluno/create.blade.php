@extends('layouts.main')

@section('titulo', 'Novo aluno')

@section('conteudo')
<div class="max-w-3xl mx-auto py-8 px-4">
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Novo aluno</h1>
    <form action="{{ route('alunos.store') }}" method="POST" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6">
        @csrf
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Nome do aluno</label>
            <input type="text" name="nome" class="w-full rounded-xl border border-slate-200 px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Matrícula</label>
            <input type="text" name="matricula" class="w-full rounded-xl border border-slate-200 px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Turma</label>
            <select name="turma_id" class="w-full rounded-xl border border-slate-200 px-3 py-2" required>
                <option value="">Selecione...</option>
                @foreach($turmas as $turma)
                    <option value="{{ $turma->id }}">{{ $turma->nome }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="rounded-xl bg-[#00508f] px-4 py-2 text-white font-semibold">Salvar</button>
            <a href="{{ route('alunos.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">Cancelar</a>
        </div>
    </form>
</div>
@endsection