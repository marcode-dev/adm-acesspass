@extends('layouts.main')

@section('titulo', 'Editar turma')

@section('conteudo')
<div class="max-w-3xl mx-auto py-8 px-4">
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Editar turma</h1>
    <form action="{{ route('turmas.update', $turma->id) }}" method="POST" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Nome da turma</label>
            <input type="text" name="nome" value="{{ $turma->nome }}" class="w-full rounded-xl border border-slate-200 px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Evento</label>
            <select name="evento_id" class="w-full rounded-xl border border-slate-200 px-3 py-2" required>
                @foreach($eventos as $evento)
                    <option value="{{ $evento->id }}" @selected($turma->evento_id == $evento->id)>{{ $evento->nome }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="rounded-xl bg-[#00508f] px-4 py-2 text-white font-semibold">Salvar</button>
            <a href="{{ route('turmas.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">Cancelar</a>
        </div>
    </form>
</div>
@endsection