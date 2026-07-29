@extends('layouts.main')

@section('titulo', 'Dashboard')

@section('conteudo')
<div class="max-w-7xl mx-auto py-8 px-4 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard Geral</h1>
            <p class="text-sm text-slate-500">Métricas consolidadas dos seus eventos, turmas, alunos e visitantes.</p>
        </div>
        <a href="{{ route('importacao.index') }}" class="rounded-xl bg-[#00508f] px-4 py-2 text-white font-semibold">Importar visitantes</a>
    </div>

    <div class="grid gap-4 md:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Eventos</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalEventos }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Turmas</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalTurmas }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Alunos</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalAlunos }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Visitantes</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalVisitantes }}</p>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-slate-900">Ações rápidas</h2>
        <div class="mt-4 flex flex-wrap gap-3">
            <a href="{{ route('eventos.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Eventos</a>
            <a href="{{ route('turmas.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Turmas</a>
            <a href="{{ route('alunos.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Alunos</a>
            <a href="{{ route('importacao.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Importação</a>
        </div>
    </div>
</div>
@endsection