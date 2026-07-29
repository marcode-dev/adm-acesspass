<x-guest-layout>
    <!-- CDN de backup do Tailwind CSS para garantir que os estilos carreguem imediatamente -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        red: {
                            750: '#d90000',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Importando a fonte Inter para ficar igual ao Figma -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif !important;
        }
    </style>

    <div class="w-full h-screen flex bg-[#F8F9FA] overflow-hidden">

        <!-- Lado esquerdo (Imagem reta sem arredondamentos, cobrindo 100% da tela) -->
        <div class="hidden lg:block lg:w-1/2 h-full overflow-hidden bg-white">
            <img
                src="{{ asset('images/senai.jpg') }}"
                alt="SENAI Campus"
                class="w-full h-full object-cover"
            >
        </div>

        <!-- Lado direito (Fundo cinza claro com card de login compacto e centralizado, sem rolar) -->
        <div class="w-full lg:w-1/2 h-full flex items-center justify-center p-6 sm:p-10 bg-[#F8F9FA]">

            <!-- Card de Login Compacto -->
            <div class="bg-white rounded-[24px] shadow-[0_15px_40px_rgba(0,0,0,0.04)] p-8 md:p-10 w-full max-w-[460px] transition-all">

                <!-- Logo -->
                <div class="mb-6">
                    <img
                        src="{{ asset('images/logo-senai.png') }}"
                        alt="Logo SENAI"
                        class="h-[30px] object-contain w-auto"
                    >
                </div>

                <!-- Título e Subtítulo -->
                <h1 class="text-[34px] font-extrabold text-[#1A1A1A] leading-none mb-1 tracking-tight">
                    Atena
                </h1>

                <p class="text-gray-500 text-sm leading-relaxed mb-6">
                    Painel administrativo de eventos<br>
                    Realize o login para continuar
                </p>

                <h2 class="text-[22px] font-bold text-[#1A1A1A] mb-5 tracking-tight">
                    Login
                </h2>

                <!-- Status -->
                <x-auth-session-status
                    class="mb-4"
                    :status="session('status')"
                />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-4">
                        <label
                            for="email"
                            class="block text-gray-700 font-semibold mb-1.5 text-xs tracking-wide uppercase"
                        >
                            Email
                        </label>

                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                <!-- Ícone de Envelope (Heroicons Solid) -->
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                </svg>
                            </div>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="email@email.com"
                                class="w-full border @error('email') border-red-500 focus:ring-red-500 @else border-gray-200 focus:ring-[#FF0000] @enderror rounded-[10px] pl-10 pr-4 py-2.5 focus:outline-none focus:ring-2 focus:border-transparent text-gray-800 placeholder-gray-400 bg-white text-sm shadow-sm transition-all"
                            >
                        </div>

                        @error('email')
                            <p class="text-red-500 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Senha (com funcionalidade de visualização interativa via Alpine.js) -->
                    <div class="mb-6" x-data="{ showPassword: false }">
                        <label
                            for="password"
                            class="block text-gray-700 font-semibold mb-1.5 text-xs tracking-wide uppercase"
                        >
                            Senha
                        </label>

                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                <!-- Ícone de Cadeado (Heroicons Solid) -->
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input
                                id="password"
                                :type="showPassword ? 'text' : 'password'"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••••••"
                                class="w-full border @error('password') border-red-500 focus:ring-red-500 @else border-gray-200 focus:ring-[#FF0000] @enderror rounded-[10px] pl-10 pr-10 py-2.5 focus:outline-none focus:ring-2 focus:border-transparent text-gray-800 placeholder-gray-400 bg-white text-sm shadow-sm transition-all"
                            >
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="text-gray-400 hover:text-gray-600 focus:outline-none"
                                >
                                    <!-- Olho Aberto (quando showPassword é false) -->
                                    <svg x-show="!showPassword" class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <!-- Olho Fechado (quando showPassword é true) -->
                                    <svg x-show="showPassword" class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        @error('password')
                            <p class="text-red-500 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Botão Entrar -->
                    <button
                        type="submit"
                        class="w-full bg-[#FF0000] hover:bg-[#E60000] text-white font-bold py-3 rounded-[10px] transition-all duration-150 shadow-md hover:shadow-lg text-base flex items-center justify-center active:scale-[0.99]"
                    >
                        Entrar
                    </button>

                    <!-- Link para Cadastro -->
                    <div class="mt-5 text-center">
                        <p class="text-xs text-gray-500">
                            Não possui uma conta? 
                            <a href="{{ route('register') }}" class="font-bold text-[#FF0000] hover:underline">
                                Registre-se
                            </a>
                        </p>
                    </div>

                </form>

            </div>

        </div>

    </div>
</x-guest-layout>