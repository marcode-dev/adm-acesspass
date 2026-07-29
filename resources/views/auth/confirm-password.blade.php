@extends('layouts.main')

@section('titulo', 'Confirmar Senha - SENAI Atena')

@section('conteudo')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">

<div class="bg-slate-50 text-slate-800 antialiased w-full flex items-center justify-center min-h-[calc(100vh-64px)] generic-container p-4">
    
    <div class="bg-white rounded-2xl border border-slate-200 shadow-md p-6 md:p-8 max-w-md w-full transition-all hover:shadow-lg">
        
        <div class="flex flex-col items-center text-center mb-6">
            <div class="w-12 h-12 bg-red-50 text-[#e30613] rounded-2xl flex items-center justify-center mb-3 shadow-xs border border-red-100/50">
                <i data-lucide="shield-alert" class="w-6 h-6"></i>
            </div>
            <h1 class="text-xl md:text-2xl font-bold text-slate-900 font-outfit tracking-tight">Área Segura</h1>
            <p class="text-xs md:text-sm text-slate-500 mt-2 leading-relaxed">
                Esta é uma área segura da aplicação. Por favor, confirme sua senha administrativa antes de continuar.
            </p>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-sm font-semibold text-slate-600">Sua Senha Atual</label>
                <div class="relative flex items-center">
                    <span class="absolute left-3.5 text-slate-400">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </span>
                    <input type="password" id="password" name="password" required autocomplete="current-password" autofocus placeholder="Digite sua senha"
                           class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#e30613] focus:bg-white text-sm text-slate-800 placeholder-slate-400 shadow-xs transition-all">
                </div>
                
                @if($errors->has('password'))
                    <span class="text-xs text-red-600 font-medium flex items-center gap-1 mt-1 bg-red-50 px-2.5 py-1.5 rounded-lg border border-red-100 w-fit">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        {{ $errors->first('password') }}
                    </span>
                @endif
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ url()->previous() }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition-colors cursor-pointer text-center no-underline">
                    VOLTAR
                </a>
                <button type="submit" class="flex items-center gap-2 px-5 py-2.5 bg-[#e30613] text-white font-medium text-sm rounded-xl hover:bg-[#b8050f] transition-colors shadow-sm cursor-pointer font-outfit">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    CONFIRMAR
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Inicializa os ícones Lucide na página carregada
        if(typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endsection