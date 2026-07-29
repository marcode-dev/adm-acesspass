@extends('layouts.main')

@section('titulo', 'Meus Eventos')

@section('conteudo')
<div class="flex-1 p-8 overflow-y-auto bg-slate-50">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Meus Eventos</h1>
            <p class="text-sm text-slate-500 mt-1">Gerencie e acompanhe o desempenho de seus eventos técnicos.</p>
        </div>
        <a href="{{ route('eventos.create') }}" class="bg-[#ff0000] text-white font-bold px-6 py-3 rounded-full text-xs uppercase tracking-wider shadow-md no-underline hover:bg-red-700 transition-colors">
            + Criar Novo Evento
        </a>
    </div>

    <div class="flex items-center justify-start gap-2 border-b border-slate-200 pb-px mb-8">
        <button id="aba-todos" class="px-6 py-2.5 text-sm font-bold bg-[#0f4c81] text-white rounded-t-lg transition-all border-none cursor-pointer">
            Todos ({{ $ativos->count() + $agendados->count() + $finalizados->count() }})
        </button>
        <button id="aba-ativos" class="px-6 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-800 bg-transparent rounded-t-lg transition-all border-none cursor-pointer">
            Ativos ({{ $ativos->count() }})
        </button>
        <button id="aba-agendados" class="px-6 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-800 bg-transparent rounded-t-lg transition-all border-none cursor-pointer">
            Agendados ({{ $agendados->count() }})
        </button>
        <button id="aba-finalizados" class="px-6 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-800 bg-transparent rounded-t-lg transition-all border-none cursor-pointer">
            Finalizados ({{ $finalizados->count() }})
        </button>
    </div>

    <div id="conteudo-abas">
        <div id="grid-todos" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php($todos = $ativos->concat($agendados)->concat($finalizados))
            @forelse($todos as $evento)
                <a href="{{ route('eventos.admin', $evento->id) }}" class="block no-underline text-inherit transition-transform hover:scale-[1.01]">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col h-full">
                        <div class="h-44 bg-slate-200 relative bg-cover bg-center" style="background-image: url('{{ $evento->foto ? asset('storage/' . $evento->foto) : 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=400&auto=format&fit=crop' }}');">
                            <span class="absolute top-4 left-4 {{ $evento->status === 'ativo' ? 'bg-[#22c55e]' : ($evento->status === 'agendado' ? 'bg-[#0f4c81]' : 'bg-slate-500') }} text-white font-bold text-[10px] px-3 py-1 rounded-full uppercase tracking-wider">
                                {{ ucfirst($evento->status ?? 'ativo') }}
                            </span>
                        </div>
                        <div class="p-5 flex flex-col justify-between flex-1">
                            <div>
                                <h3 class="text-base font-bold text-slate-900 mb-2">{{ $evento->nome }}</h3>
                                <p class="text-xs text-slate-500 mb-1 flex items-center gap-1.5"><i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i> {{ \Carbon\Carbon::parse($evento->data)->format('d M, Y') }} - {{ $evento->hora_inicio }} às {{ $evento->hora_termino }}</p>
                                <p class="text-xs text-slate-500 mb-4 flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i> {{ $evento->local }}</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                <span>Capacidade: <strong>{{ $evento->capacidade }} vagas</strong></span>
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-12 bg-white rounded-2xl border border-slate-200">
                    <p class="text-sm text-slate-400">Nenhum evento cadastrado até o momento.</p>
                </div>
            @endforelse
        </div>
        
        <div id="grid-ativos" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 hidden">
            @forelse($ativos as $evento)
                <a href="{{ route('eventos.admin', $evento->id) }}" class="block no-underline text-inherit transition-transform hover:scale-[1.01]">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col h-full">
                        <div class="h-44 bg-slate-200 relative bg-cover bg-center" style="background-image: url('{{ $evento->foto ? asset('storage/' . $evento->foto) : 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=400&auto=format&fit=crop' }}');">
                            <span class="absolute top-4 left-4 bg-[#22c55e] text-white font-bold text-[10px] px-3 py-1 rounded-full uppercase tracking-wider">
                                Ativo
                            </span>
                        </div>
                        <div class="p-5 flex flex-col justify-between flex-1">
                            <div>
                                <h3 class="text-base font-bold text-slate-900 mb-2">{{ $evento->nome }}</h3>
                                <p class="text-xs text-slate-500 mb-1 flex items-center gap-1.5"><i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i> {{ \Carbon\Carbon::parse($evento->data)->format('d M, Y') }} - {{ $evento->hora_inicio }} às {{ $evento->hora_termino }}</p>
                                <p class="text-xs text-slate-500 mb-4 flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i> {{ $evento->local }}</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                <span>Capacidade: <strong>{{ $evento->capacidade }} vagas</strong></span>
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-12 bg-white rounded-2xl border border-slate-200">
                    <p class="text-sm text-slate-400">Nenhum evento ativo cadastrado no momento.</p>
                </div>
            @endforelse
        </div>

        <div id="grid-agendados" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 hidden">
            @forelse($agendados as $evento)
                <a href="{{ route('eventos.admin', $evento->id) }}" class="block no-underline text-inherit transition-transform hover:scale-[1.01]">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col h-full">
                        <div class="h-44 bg-slate-200 relative bg-cover bg-center" style="background-image: url('{{ $evento->foto ? asset('storage/' . $evento->foto) : 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=400&auto=format&fit=crop' }}');">
                            <span class="absolute top-4 left-4 bg-[#0f4c81] text-white font-bold text-[10px] px-3 py-1 rounded-full uppercase tracking-wider">
                                Agendado
                            </span>
                        </div>
                        <div class="p-5 flex flex-col justify-between flex-1">
                            <div>
                                <h3 class="text-base font-bold text-slate-900 mb-2">{{ $evento->nome }}</h3>
                                <p class="text-xs text-slate-500 mb-1 flex items-center gap-1.5"><i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i> {{ \Carbon\Carbon::parse($evento->data)->format('d M, Y') }} - {{ $evento->hora_inicio }} às {{ $evento->hora_termino }}</p>
                                <p class="text-xs text-slate-500 mb-4 flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i> {{ $evento->local }}</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                <span>Capacidade: <strong>{{ $evento->capacidade }} vagas</strong></span>
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-12 bg-white rounded-2xl border border-slate-200">
                    <p class="text-sm text-slate-400">Nenhum evento agendado cadastrado no momento.</p>
                </div>
            @endforelse
        </div>

        <div id="grid-finalizados" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 hidden">
            @forelse($finalizados as $evento)
                <a href="{{ route('eventos.admin', $evento->id) }}" class="block no-underline text-inherit transition-transform hover:scale-[1.01]">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col h-full">
                        <div class="h-44 bg-slate-200 relative bg-cover bg-center" style="background-image: url('{{ $evento->foto ? asset('storage/' . $evento->foto) : 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=400&auto=format&fit=crop' }}');">
                            <span class="absolute top-4 left-4 bg-slate-500 text-white font-bold text-[10px] px-3 py-1 rounded-full uppercase tracking-wider">
                                Finalizado
                            </span>
                        </div>
                        <div class="p-5 flex flex-col justify-between flex-1">
                            <div>
                                <h3 class="text-base font-bold text-slate-900 mb-2">{{ $evento->nome }}</h3>
                                <p class="text-xs text-slate-500 mb-1 flex items-center gap-1.5"><i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i> {{ \Carbon\Carbon::parse($evento->data)->format('d M, Y') }} - {{ $evento->hora_inicio }} às {{ $evento->hora_termino }}</p>
                                <p class="text-xs text-slate-500 mb-4 flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i> {{ $evento->local }}</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                <span>Capacidade: <strong>{{ $evento->capacidade }} vagas</strong></span>
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-12 bg-white rounded-2xl border border-slate-200">
                    <p class="text-sm text-slate-400">Nenhum evento finalizado cadastrado no momento.</p>
                </div>
            @endforelse
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const abaTodos = document.getElementById('aba-todos');
        const abaAtivos = document.getElementById('aba-ativos');
        const abaAgendados = document.getElementById('aba-agendados');
        const abaFinalizados = document.getElementById('aba-finalizados');

        const gridTodos = document.getElementById('grid-todos');
        const gridAtivos = document.getElementById('grid-ativos');
        const gridAgendados = document.getElementById('grid-agendados');
        const gridFinalizados = document.getElementById('grid-finalizados');

        function gerenciarAbas(abaAtiva, gridAtivo, todasAbas, todosGrids) {
            todosGrids.forEach(g => g.classList.add('hidden'));
            gridAtivo.classList.remove('hidden');

            todasAbas.forEach(a => {
                a.className = "px-6 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-800 bg-transparent rounded-t-lg transition-all border-none cursor-pointer";
            });
            abaAtiva.className = "px-6 py-2.5 text-sm font-bold bg-[#0f4c81] text-white rounded-t-lg transition-all border-none cursor-pointer";
        }

        abaTodos.addEventListener('click', () => gerenciarAbas(abaTodos, gridTodos, [abaTodos, abaAtivos, abaAgendados, abaFinalizados], [gridTodos, gridAtivos, gridAgendados, gridFinalizados]));
        abaAtivos.addEventListener('click', () => gerenciarAbas(abaAtivos, gridAtivos, [abaTodos, abaAtivos, abaAgendados, abaFinalizados], [gridTodos, gridAtivos, gridAgendados, gridFinalizados]));
        abaAgendados.addEventListener('click', () => gerenciarAbas(abaAgendados, gridAgendados, [abaTodos, abaAtivos, abaAgendados, abaFinalizados], [gridTodos, gridAtivos, gridAgendados, gridFinalizados]));
        abaFinalizados.addEventListener('click', () => gerenciarAbas(abaFinalizados, gridFinalizados, [abaTodos, abaAtivos, abaAgendados, abaFinalizados], [gridTodos, gridAtivos, gridAgendados, gridFinalizados]));
    });
</script>
@endsection