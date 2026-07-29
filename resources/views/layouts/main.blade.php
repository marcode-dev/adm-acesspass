<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @php
        $viteBase = rtrim(env('ASSET_URL', asset('/')), '/');
    @endphp
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-outfit { font-family: 'Outfit', sans-serif; }
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }
        .animate-blink { animation: blink 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col relative">

    <div id="atenaDrawerMenu" class="fixed inset-y-0 left-0 w-[280px] bg-white border-r border-slate-200 z-50 shadow-2xl transform -translate-x-full transition-transform duration-300 ease-in-out flex flex-col justify-between p-4">
        <div>
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/logo-senai.png') }}"
                         alt="SENAI São Paulo"
                         class="h-8 w-auto object-contain" />
                </div>
                <button id="closeMenuBtn" class="text-slate-400 hover:text-slate-600 p-1 rounded hover:bg-slate-100 transition-colors cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <nav class="mt-6 space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:text-slate-900 font-medium text-sm rounded-xl hover:bg-slate-50 transition-colors">
                    <i data-lucide="home" class="w-5 h-5 text-slate-400"></i> Página Inicial
                </a>
                <a href="{{ route('eventos.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:text-slate-900 font-medium text-sm rounded-xl hover:bg-slate-50 transition-colors">
                    <i data-lucide="layout-dashboard" class="w-5 h-5 text-slate-400"></i> Meus Eventos
                </a>
            </nav>
        </div>
    </div>

    <div id="menuOverlay" class="fixed inset-0 bg-slate-900/30 backdrop-blur-xs z-40 hidden transition-opacity duration-300 opacity-0"></div>

    <header class="h-16 min-h-[64px] bg-white border-b border-slate-200 px-6 flex items-center justify-between z-10 w-full">
        <div class="flex items-center gap-4">
            <button id="openMenuBtn" class="text-slate-600 hover:text-slate-900 cursor-pointer p-1 rounded hover:bg-slate-100 transition-colors">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logo-senai.png') }}"
                     alt="SENAI São Paulo"
                     class="h-8 w-auto object-contain" />
            </div>
        </div>

        <div class="flex items-center gap-6">

            <div class="relative inline-block text-left">
                <button type="button" id="btnUserMenu" class="h-9 w-9 rounded-full bg-[#ebf1f9] border border-slate-200 flex items-center justify-center text-slate-600 font-semibold text-sm cursor-pointer hover:bg-slate-200 transition-colors">
                    <i data-lucide="user" class="w-5 h-5 text-slate-500"></i>
                </button>

                <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl border border-slate-200 shadow-lg py-1 z-50">
                    <div class="px-4 py-2 border-b border-slate-100">
                        <p class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Usuário</p>
                        <p class="text-sm font-semibold text-slate-700 truncate">{{ auth()->user()->name ?? 'Administrador' }}</p>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 transition-colors">
                        <i data-lucide="settings" class="w-4 h-4 text-slate-400"></i>
                        Meu Perfil
                    </a>

                    <hr class="border-slate-100 my-1">

                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 text-left border-none bg-transparent cursor-pointer transition-colors font-medium">
                            <i data-lucide="log-out" class="w-4 h-4 text-red-500"></i>
                            Sair do Sistema
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <div class="flex flex-1 w-full overflow-auto min-h-0">
        @yield('conteudo')
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();

        // Lógica do menu lateral
        document.getElementById('openMenuBtn').addEventListener('click', () => {
            document.getElementById('atenaDrawerMenu').classList.remove('-translate-x-full');
            document.getElementById('menuOverlay').classList.remove('hidden');
        });
        document.getElementById('closeMenuBtn').addEventListener('click', () => {
            document.getElementById('atenaDrawerMenu').classList.add('-translate-x-full');
            document.getElementById('menuOverlay').classList.add('hidden');
        });

        // Lógica do Dropdown de Usuário (Sair/Perfil)
        document.addEventListener('DOMContentLoaded', () => {
            const btnUserMenu = document.getElementById('btnUserMenu');
            const userDropdown = document.getElementById('userDropdown');

            if (btnUserMenu && userDropdown) {
                // Abre e fecha ao clicar no botão
                btnUserMenu.addEventListener('click', (e) => {
                    e.stopPropagation();
                    userDropdown.classList.toggle('hidden');
                });

                // Fecha se o usuário clicar fora do menu
                document.addEventListener('click', (e) => {
                    if (!userDropdown.contains(e.target) && e.target !== btnUserMenu) {
                        userDropdown.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>