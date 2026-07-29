@extends('layouts.main')

@section('titulo', 'Central de Importação')

@section('conteudo')
<div class="max-w-5xl mx-auto py-10 px-4">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <h1 class="text-2xl font-bold text-slate-900">Central de Importação</h1>
        <p class="text-sm text-slate-600 mt-2">Faça o upload de arquivos exportados pela portaria para unificar visitantes no banco central.</p>

        @if (session('sucesso'))
            <div class="mt-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                {{ session('sucesso') }}
            </div>
        @endif

        <form action="{{ route('importacao.importar') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Evento</label>
                <select name="evento_id" class="w-full rounded-xl border border-slate-200 px-3 py-2" required>
                    <option value="">Selecione um evento</option>
                    @foreach($eventos as $evento)
                        <option value="{{ $evento->id }}">{{ $evento->nome }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Arquivo CSV</label>
                <input type="file" name="arquivo" accept=".csv,.txt" class="w-full rounded-xl border border-slate-200 px-3 py-2" required>
            </div>

            <button type="submit" class="rounded-xl bg-[#00508f] px-4 py-2 text-white font-semibold">Importar</button>
        </form>
    </div>
</div>
@endsection
