@extends('layouts.main')

@section('titulo', 'Meu Perfil - SENAI Atena')

@section('conteudo')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">

<div class="bg-[#f8fafc] text-[#1e293b] antialiased w-full overflow-y-auto generic-container">
    <main class="flex-1 p-6 md:p-8 max-w-4xl mx-auto w-full">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-[#1e293b] font-outfit">Configurações de Perfil</h1>
                <p class="text-sm text-[#64748b] mt-1">Gerencie as suas informações de acesso, altere sua senha e controle a segurança da sua conta.</p>
            </div>
        </div>

        <div class="space-y-6">
            
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-4 mb-5">
                    <i data-lucide="user" class="w-5 h-5 text-[#e30613]"></i>
                    <h2 class="text-lg font-bold text-[#1e293b] font-outfit">Informações da Conta</h2>
                </div>

                <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('patch')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="name" class="text-sm font-semibold text-[#334155]">Nome Completo</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-red-500 text-sm text-[#1e293b]">
                            @if($errors->updateProfileInformation->has('name'))
                                <span class="text-xs text-red-600 font-medium">{{ $errors->updateProfileInformation->first('name') }}</span>
                            @endif
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="email" class="text-sm font-semibold text-[#334155]">E-mail Corporativo</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username" class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-red-500 text-sm text-[#1e293b]">
                            @if($errors->updateProfileInformation->has('email'))
                                <span class="text-xs text-red-600 font-medium">{{ $errors->updateProfileInformation->first('email') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-end pt-2">
                        <button type="submit" class="flex items-center gap-2 px-5 py-2.5 bg-[#e30613] text-white font-medium text-sm rounded-lg hover:bg-[#b8050f] transition-colors shadow-sm cursor-pointer">
                            <i data-lucide="save" class="w-4 h-4"></i>
                            SALVAR ALTERAÇÕES
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-4 mb-5">
                    <i data-lucide="lock" class="w-5 h-5 text-blue-600"></i>
                    <h2 class="text-lg font-bold text-[#1e293b] font-outfit">Atualizar Senha</h2>
                </div>

                <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    @method('put')

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="current_password" class="text-sm font-semibold text-[#334155]">Senha Atual</label>
                            <input type="password" id="current_password" name="current_password" autocomplete="current-password" class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 text-sm text-[#1e293b]">
                            @if($errors->updatePassword->has('current_password'))
                                <span class="text-xs text-red-600 font-medium">{{ $errors->updatePassword->first('current_password') }}</span>
                            @endif
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="password" class="text-sm font-semibold text-[#334155]">Nova Senha</label>
                            <input type="password" id="password" name="password" autocomplete="new-password" class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 text-sm text-[#1e293b]">
                            @if($errors->updatePassword->has('password'))
                                <span class="text-xs text-red-600 font-medium">{{ $errors->updatePassword->first('password') }}</span>
                            @endif
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="password_confirmation" class="text-sm font-semibold text-[#334155]">Confirmar Nova Senha</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 text-sm text-[#1e293b]">
                            @if($errors->updatePassword->has('password_confirmation'))
                                <span class="text-xs text-red-600 font-medium">{{ $errors->updatePassword->first('password_confirmation') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-end pt-2">
                        <button type="submit" class="flex items-center gap-2 px-5 py-2.5 bg-slate-800 text-white font-medium text-sm rounded-lg hover:bg-slate-900 transition-colors shadow-sm cursor-pointer">
                            <i data-lucide="key-round" class="w-4 h-4"></i>
                            ALTERAR SENHA
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-red-50/50 rounded-xl border border-red-200 p-6">
                <div class="flex items-center gap-2 border-b border-red-100 pb-4 mb-4">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-[#e30613]"></i>
                    <h2 class="text-lg font-bold text-red-900 font-outfit">Zona de Perigo</h2>
                </div>
                
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <p class="text-xs text-red-700 max-w-xl leading-relaxed">
                        Uma vez que sua conta for excluída, todos os seus dados e históricos dentro do sistema Atena serão permanentemente removidos. Por favor, certifique-se antes de prosseguir.
                    </p>
                    <button type="button" id="btnOpenDeleteModal" class="flex items-center gap-2 px-4 py-2 bg-transparent border border-[#e30613] text-[#e30613] hover:bg-red-600 hover:text-white font-semibold text-xs rounded-lg transition-all shadow-sm cursor-pointer whitespace-nowrap">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                        EXCLUIR CONTA
                    </button>
                </div>
            </div>

        </div>
    </main>
</div>

<div id="deleteAccountModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs"></div>
    
    <div class="bg-white rounded-xl border border-slate-200 shadow-2xl p-6 max-w-md w-full mx-4 relative z-10 transform scale-95 transition-all">
        <h3 class="text-lg font-bold text-slate-900 font-outfit mb-2">Tem certeza absoluta?</h3>
        <p class="text-sm text-slate-500 mb-4 leading-relaxed">
            Para confirmar a exclusão da sua conta administrativa, por favor digite a sua senha de acesso abaixo.
        </p>

        <form method="post" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')

            <div class="flex flex-col gap-1.5 mb-5">
                <label for="delete_password" class="sr-only">Senha</label>
                <input type="password" id="delete_password" name="password" placeholder="Digite sua senha atual" required class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-red-500 text-sm text-[#1e293b]">
                @if($errors->userDeletion->has('password'))
                    <span class="text-xs text-red-600 font-medium mt-1">{{ $errors->userDeletion->first('password') }}</span>
                @endif
            </div>

            <div class="flex items-center justify-end gap-3">
                <button type="button" id="btnCloseDeleteModal" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-lg transition-colors cursor-pointer">
                    CANCELAR
                </button>
                <button type="submit" class="px-4 py-2 bg-[#e30613] hover:bg-[#b8050f] text-white text-xs font-bold rounded-lg transition-colors shadow-sm cursor-pointer">
                    CONFIRMAR EXCLUSÃO
                </button>
            </div>
        </form>
    </div>
</div>

@if (session('status') === 'profile-updated' || session('status') === 'password-updated')
    <div id="statusToast" class="fixed bottom-5 right-5 z-50 flex items-center gap-3 bg-white border-l-4 border-emerald-500 text-slate-800 px-4 py-3 rounded shadow-lg min-w-[300px]">
        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-500"></i>
        <span class="text-sm font-medium">Alterações salvas com sucesso!</span>
    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Recarrega ícones na view de perfil
        if(typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        // Lógica do Modal de Exclusão
        const btnOpen = document.getElementById('btnOpenDeleteModal');
        const btnClose = document.getElementById('btnCloseDeleteModal');
        const modal = document.getElementById('deleteAccountModal');

        if(btnOpen && btnClose && modal) {
            btnOpen.addEventListener('click', () => modal.classList.remove('hidden'));
            btnClose.addEventListener('click', () => modal.classList.add('hidden'));
        }

        // Auto-ocultar Toast de sucesso após 3.5 segundos
        const toast = document.getElementById('statusToast');
        if(toast) {
            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                toast.style.transition = 'all 0.3s ease';
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }
    });
</script>
@endsection