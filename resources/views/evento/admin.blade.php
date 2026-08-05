@extends('layouts.main')

@section('titulo', 'Portal de Administração - ' . $evento->nome)

@section('conteudo')
<script src="https://unpkg.com/lucide@latest"></script>

<style>
    .font-outfit { font-family: 'Outfit', sans-serif; }
    input[type="radio"]:checked + span::before {
        content: "";
        display: block;
        width: 8px;
        height: 8px;
        background-color: #2563eb;
        border-radius: 50%;
        position: absolute;
        top: 50%;
        left: 4px;
        transform: translateY(-50%);
    }
</style>

<div class="bg-[#f8fafc] text-[#1e293b] antialiased w-full min-h-[calc(100vh-64px)] overflow-visible generic-container">
    <div class="flex flex-col md:flex-row min-h-full main-container">
        
        <aside class="w-full md:w-[260px] bg-[#ebf1f9] p-4 flex flex-col gap-6 border-r border-[#e2e8f0] overflow-y-auto shrink-0">
            <div class="bg-white rounded-xl p-3 shadow-sm border border-slate-200/60">
                <div class="w-full h-28 bg-slate-300 rounded-lg mb-3 bg-cover bg-center"
                    style="background-image: url('{{ $evento->foto ? asset($evento->foto) : 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=300&auto=format&fit=crop' }}');">
                </div>
                <div class="flex flex-col gap-1.5">
                    <span class="self-start px-2 py-0.5 text-[10px] font-bold tracking-wider uppercase rounded bg-red-100 text-[#e30613]">
                        {{ $evento->status }}
                    </span>
                    <h3 class="font-bold text-sm text-[#1e293b] leading-tight">{{ $evento->nome }}</h3>
                    <p class="text-xs text-[#64748b] flex items-center gap-1">
                        <i data-lucide="calendar" class="w-3.5 h-3.5"></i> {{ \Carbon\Carbon::parse($evento->data)->format('d/m/Y') }}
                    </p>
                </div>
            </div>

            <nav class="flex flex-col gap-2">

                <a id="btnAnalytics" href="{{ route('eventos.admin.analytics', $evento->id) }}"
                   class="menu-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold bg-[#00508f] text-white transition">
                    <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                    Analytics
                </a>

                <a href="{{ route('eventos.admin.pessoas', $evento->id) }}"
                   class="menu-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    Pessoas importadas
                </a>

                <a href="{{ route('eventos.admin.importar', $evento->id) }}"
                   class="menu-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">
                    <i data-lucide="upload" class="w-5 h-5"></i>
                    Importar arquivo
                </a>

                <a href="{{ route('eventos.admin.configuracoes', $evento->id) }}"
                   id="btnConfiguracoes"
                   class="menu-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">
                    <i data-lucide="settings" class="w-5 h-5"></i>
                    Configurações
                </a>

                <!-- BOTÃO ACESSAR PORTARIA ADICIONADO AQUI -->
                <button
                    type="button"
                    id="btnAbrirModalPortaria"
                    class="menu-item flex items-center justify-between px-4 py-3 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-200 transition text-left group">
                    <div class="flex items-center gap-3">
                        <i data-lucide="external-link" class="w-5 h-5 text-slate-500 group-hover:text-slate-800"></i>
                        <div>
                            <p class="leading-none">Acessar Portaria</p>
                            <span class="text-[10px] text-slate-400 font-normal">Requer confirmação</span>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:translate-x-0.5 transition-transform"></i>
                </button>

                <hr class="my-2 border-slate-300">

                <a href="{{ route('eventos.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-200 transition">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                    Voltar aos Eventos
                </a>

            </nav>
        </aside>

        <main class="flex-1 p-6 md:p-8 overflow-y-auto min-h-0 w-full max-w-7xl mx-auto">
            @php($section = $section ?? (request()->routeIs('eventos.admin.pessoas') ? 'pessoas' : (request()->routeIs('eventos.admin.importar') ? 'importar' : 'analytics')))

            @if($section === 'pessoas')
                @include('evento.admin.pessoas')
            @elseif($section === 'importar')
                @include('evento.admin.importar')
            @elseif($section === 'configuracoes')
                @include('evento.admin.configuracoes')
            @else
                @include('evento.admin.analytics')
            @endif
        </main>
    </div>
</div>

<!-- MODAL DE CONFIRMAÇÃO DE SENHA DA PORTARIA -->
<div id="modalSenhaPortaria" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-2xl p-6 max-w-sm w-full mx-4 shadow-xl border border-slate-100">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-base font-bold text-slate-900">Confirmar Identidade</h3>
            <button type="button" id="btnFecharModalPortaria" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <p class="text-xs text-slate-500 mb-4 leading-relaxed">Digite sua senha atual para redirecionar de forma segura ao módulo de Portaria.</p>

        <form action="{{ route('portaria.validar-acesso') }}" method="POST" target="_blank" rel="noopener noreferrer" class="space-y-4">
            @csrf
            <input type="hidden" name="evento_id" value="{{ $evento->id }}">
            <input type="password" name="senha" placeholder="Digite sua senha" required
                   class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-[#00508f] text-sm">
            @error('senha')
                <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror

            <div class="flex gap-2">
                <button type="button" id="btnCancelarModalPortaria"
                        class="flex-1 py-2 rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 text-xs font-semibold transition">
                    Cancelar
                </button>
                <button type="submit"
                        class="flex-1 py-2 rounded-xl text-white bg-[#00508f] hover:bg-blue-800 text-xs font-semibold transition">
                    Confirmar e Ir
                </button>
            </div>
        </form>
    </div>
</div>

<div id="toastContainer" class="fixed bottom-5 right-5 z-50 pointer-events-none"></div>

<script>
    lucide.createIcons();

    // Lógica do Modal da Portaria
    const modalPortaria = document.getElementById('modalSenhaPortaria');
    const btnAbrirModal = document.getElementById('btnAbrirModalPortaria');
    const btnAbrirModalConfig = document.getElementById('btnAbrirModalPortariaConfig');
    const btnFecharModal = document.getElementById('btnFecharModalPortaria');           
    const btnCancelarModal = document.getElementById('btnCancelarModalPortaria');

    const abrirModalPortaria = () => modalPortaria.classList.remove('hidden');
    const fecharModal = () => modalPortaria.classList.add('hidden');

    if (btnAbrirModal) {
        btnAbrirModal.addEventListener('click', abrirModalPortaria);
    }

    if (btnAbrirModalConfig) {
        btnAbrirModalConfig.addEventListener('click', abrirModalPortaria);
    }

    const btnExcluirEvento = document.getElementById('btnExcluirEvento');
    const formExcluirEvento = document.getElementById('formExcluirEvento');

    if (btnExcluirEvento && formExcluirEvento) {
        btnExcluirEvento.addEventListener('click', () => {
            if (confirm('Tem certeza que deseja excluir este evento? Esta ação não pode ser desfeita.')) {
                formExcluirEvento.submit();
            }
        });
    }

    if (btnFecharModal) {
        btnFecharModal.addEventListener('click', fecharModal);
    }

    if (btnCancelarModal) {
        btnCancelarModal.addEventListener('click', fecharModal);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const toastContainer = document.getElementById('toastContainer');
        const hiddenFileInput = document.getElementById('hiddenFileInput');
        const uploadTriggers = document.querySelectorAll('.btnTriggerUpload');
        
        uploadTriggers.forEach(trigger => {
            trigger.addEventListener('click', () => {
                hiddenFileInput.click();
            });
        });

        if (hiddenFileInput) {
            hiddenFileInput.addEventListener('change', (e) => {
                if(e.target.files.length > 0) {
                    showToast(`Arquivo "${e.target.files[0].name}" carregado. Lembre-se de salvar.`);
                }
            });
        }

        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = "mb-3 flex items-center gap-3 bg-white border-l-4 border-[#e30613] text-slate-800 px-4 py-3 rounded shadow-lg transition-all duration-300 opacity-0 transform translate-y-2 pointer-events-auto min-w-[300px]";
            
            toast.innerHTML = `
                <i data-lucide="check-circle" class="w-5 h-5 text-[#e30613]"></i>
                <span class="text-sm font-medium">${message}</span>
            `;
            
            toastContainer.appendChild(toast);
            lucide.createIcons({ node: toast });

            setTimeout(() => {
                toast.classList.remove('opacity-0', 'translate-y-2');
            }, 10);

            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => { toast.remove(); }, 300);
            }, 3500);
        }
    });
</script>
@endsection