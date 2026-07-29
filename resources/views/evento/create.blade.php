@extends('layouts.main')

@section('titulo', 'Novo Evento - Informações')

@section('conteudo')
<div class="flex-1 p-8 overflow-y-auto bg-slate-50">
    
    <a href="{{ route('eventos.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#0f4c81] hover:underline mb-6 no-underline">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> Voltar
    </a>

    <div class="max-w-2xl mx-auto bg-white rounded-3xl border border-slate-200 p-8 shadow-xs">
        
        <h1 class="text-2xl font-bold text-slate-900 mb-8">Novo Evento</h1>

        <div class="flex items-center justify-start gap-12 border-b border-slate-200 pb-6 mb-10 relative">
            <div class="flex items-center gap-2 relative z-10 bg-white pr-4">
                <span class="w-6 h-6 rounded-full bg-[#0f4c81] text-white flex items-center justify-center text-xs font-bold">1</span>
                <span class="text-sm font-bold text-[#0f4c81]">Básico</span>
            </div>
            
            <div class="flex items-center gap-2 relative z-10 bg-white px-4">
                <span class="w-6 h-6 rounded-full border border-slate-300 text-slate-500 flex items-center justify-center text-xs font-medium">2</span>
                <span class="text-sm font-medium text-slate-500">Mídia</span>
            </div>
            <div class="absolute left-0 right-0 top-[11px] h-[1px] bg-slate-200 -z-0"></div>
        </div>

        {{-- Mensagem de erros com o laço correto --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                <ul class="list-disc list-inside text-xs text-red-600 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('eventos.store') }}" method="POST">
            @csrf

            <div class="space-y-8">
                <div class="space-y-4">
                    <div class="flex items-center gap-2 border-l-4 border-[#0f4c81] pl-3">
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide">Informações Básicas</h2>
                    </div>

                    <div class="space-y-1">
                        <label for="nome" class="text-xs font-semibold text-slate-500">Nome do Evento</label>
                        <input type="text" id="nome" name="nome" value="{{ old('nome') }}" required placeholder="Ex: Demonstração Final de Projeto - Mecatrônica" class="w-full bg-white border border-slate-200 rounded-lg px-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#0f4c81]">
                    </div>

                    <div class="space-y-1">
                        <label for="categoria" class="text-xs font-semibold text-slate-500">Categoria</label>
                        <div class="relative">
                            <select id="categoria" name="categoria" required class="w-full bg-white border border-slate-200 rounded-lg px-4 py-3 text-sm text-slate-800 appearance-none focus:outline-none focus:border-[#0f4c81]">
                                <option value="" disabled selected>Selecione uma categoria</option>
                                <option value="ativo" {{ old('categoria') == 'ativo' ? 'selected' : '' }}>Ativo</option>
                                <option value="agendado" {{ old('categoria') == 'agendado' ? 'selected' : '' }}>Agendado</option>
                                <option value="finalizado" {{ old('categoria') == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-2 border-l-4 border-[#0f4c81] pl-3">
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide">Data e Local</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="space-y-1">
                            <label for="data" class="text-xs font-semibold text-slate-500">Data do Evento</label>
                            <input type="date" id="data" name="data" value="{{ old('data') }}" required class="w-full bg-white border border-slate-200 rounded-lg px-4 py-3 text-sm text-slate-400 focus:outline-none focus:border-[#0f4c81]">
                        </div>
                        <div class="space-y-1">
                            <label for="hora_inicio" class="text-xs font-semibold text-slate-500">Hora de Início</label>
                            <input type="time" id="hora_inicio" name="hora_inicio" value="{{ old('hora_inicio') }}" required class="w-full bg-white border border-slate-200 rounded-lg px-4 py-3 text-sm text-slate-400 focus:outline-none focus:border-[#0f4c81]">
                        </div>
                        <div class="space-y-1">
                            <label for="hora_termino" class="text-xs font-semibold text-slate-500">Hora de Término</label>
                            <input type="time" id="hora_termino" name="hora_termino" value="{{ old('hora_termino') }}" required class="w-full bg-white border border-slate-200 rounded-lg px-4 py-3 text-sm text-slate-400 focus:outline-none focus:border-[#0f4c81]">
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label for="local" class="text-xs font-semibold text-slate-500">Local/Auditório</label>
                        <input type="text" id="local" name="local" value="{{ old('local') }}" required placeholder="Auditório Principal SENAI" class="w-full bg-white border border-slate-200 rounded-lg px-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#0f4c81]">
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-2 border-l-4 border-[#0f4c81] pl-3">
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide">Regras de Entrada</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-xl">
                        <div class="space-y-1">
                            <label for="capacidade" class="text-xs font-semibold text-slate-500">Capacidade Máxima</label>
                            <input type="number" id="capacidade" name="capacidade" value="{{ old('capacidade', '0') }}" required class="w-full bg-white border border-slate-200 rounded-lg px-4 py-3 text-sm text-slate-800 focus:outline-none focus:border-[#0f4c81]">
                        </div>

                        <div class="space-y-1">
                            <label for="senha_evento" class="text-xs font-semibold text-slate-500">Senha do Evento (Forte)</label>
                            <input type="password" id="senha_evento" name="senha_evento" required placeholder="Letras, números e símbolos" class="w-full bg-white border border-slate-200 rounded-lg px-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#0f4c81]">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-6 border-t border-slate-100 mt-8">
                    <a href="{{ route('eventos.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800 no-underline">
                        Cancelar
                    </a>
                    <button type="submit" class="bg-[#ff0000] text-white font-bold px-6 py-3.5 rounded-full flex items-center gap-2 text-xs uppercase tracking-wider shadow-md">
                        AVANÇAR PARA MÍDIA <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection