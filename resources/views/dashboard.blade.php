@extends('layouts.main')

@section('titulo', 'Atena - Home')

@section('conteudo')
<main class="max-w-5xl mx-auto w-full px-4 py-12 flex flex-col items-center">

    {{-- Header / Boas-vindas --}}
    <section class="text-center mb-12">
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-50 text-[#e30613] text-[10px] font-bold uppercase tracking-wider mb-5 border border-red-100">
            <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
            Sistema de Gestão SENAI
        </div>

        <h1 class="text-4xl font-extrabold text-slate-950 tracking-tight mb-4">
            Bem-vindo ao <span class="text-[#e30613]">Atena</span>
        </h1>

        <p class="text-base text-slate-500 max-w-2xl mx-auto leading-relaxed">
            Sua plataforma centralizada para controle de portaria, gestão de visitantes e análise de eventos em tempo real.
        </p>
    </section>

    {{-- Container do Card Centralizado --}}
    <!-- ALTERAÇÃO AQUI: Trocamos o grid por um flex justify-center com largura máxima controlada -->
    <div class="flex justify-center w-full max-w-md">

        {{-- Card: Meus Eventos --}}
        <a href="{{ url('/eventos') }}"
           class="group bg-white rounded-2xl border border-slate-100 p-8 shadow-sm hover:shadow-md transition-all duration-300 min-h-[250px] flex flex-col justify-between w-full">

            <div>
                <div class="w-12 h-12 rounded-xl bg-red-50 text-[#e30613] flex items-center justify-center mb-5">
                    <i data-lucide="calendar" class="w-6 h-6"></i>
                </div>

                <h2 class="text-2xl font-bold text-slate-900 mb-2">
                    Meus Eventos
                </h2>

                <p class="text-[14px] text-slate-400 font-normal leading-relaxed">
                    Acesse a lista de eventos ativos, gerencie portarias em tempo real e visualize o fluxo de entrada e saída.
                </p>
            </div>

            <div class="mt-6 flex items-center gap-1 text-[#e30613] text-[14px] font-bold">
                Acessar Módulo
                <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
            </div>
        </a>

    </div>

</main>
@endsection