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

        <!-- Lado direito (Fundo cinza claro com card de cadastro compacto e centralizado, sem rolar) -->
        <div class="w-full lg:w-1/2 h-full flex items-center justify-center p-6 sm:p-8 bg-[#F8F9FA]">

            <!-- Card de Cadastro Compacto -->
            <div class="bg-white rounded-[24px] shadow-[0_15px_40px_rgba(0,0,0,0.04)] p-6 sm:p-8 w-full max-w-[480px] transition-all">

                <!-- Logo SENAI com verificação local -->
                <div class="mb-5">
                    @if(file_exists(public_path('images/logo-senai.png')))
                        <img 
                            src="{{ asset('images/logo-senai.png') }}" 
                            alt="Logo SENAI" 
                            class="h-[30px] object-contain w-auto"
                        >
                    @else
                        <!-- Fallback para o logotipo oficial em vetor SVG caso o arquivo local não exista -->
                        <img 
                            src="https://upload.wikimedia.org/wikipedia/commons/8/8c/SENAI_Logo.svg" 
                            alt="Logo SENAI Fallback" 
                            class="h-[30px] object-contain w-auto"
                        >
                    @endif
                </div>

                <!-- Título e Subtítulo -->
                <h1 class="text-[30px] font-extrabold text-[#1A1A1A] leading-none mb-1 tracking-tight">
                    Atena
                </h1>

                <p class="text-gray-500 text-sm leading-relaxed mb-5">
                    Crie sua conta administrativa<br>
                    Preencha os dados para começar.
                </p>

                <h2 class="text-[20px] font-bold text-[#1A1A1A] mb-4 tracking-tight">
                    Cadastro
                </h2>

                <!-- Status -->
                <x-auth-session-status
                    class="mb-4"
                    :status="session('status')"
                />

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Nome Completo -->
                    <div class="mb-3.5">
                        <label 
                            for="name" 
                            class="block text-gray-700 font-semibold mb-1 text-xs tracking-wide uppercase"
                        >
                            Nome Completo
                        </label>
                        
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                <!-- Ícone de Usuário (Heroicons Solid) -->
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input 
                                id="name" 
                                type="text" 
                                name="name" 
                                value="{{ old('name') }}" 
                                required 
                                autofocus 
                                placeholder="Seu nome completo"
                                class="w-full border @error('name') border-red-500 focus:ring-red-500 @else border-gray-200 focus:ring-[#FF0000] @enderror rounded-[10px] pl-10 pr-4 py-2.5 focus:outline-none focus:ring-2 focus:border-transparent text-gray-800 placeholder-gray-400 bg-white text-sm shadow-sm transition-all"
                            >
                        </div>
                        
                        @error('name') 
                            <p class="text-red-500 text-sm mt-2">
                                {{ $message }}
                            </p> 
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3.5">
                        <label 
                            for="email" 
                            class="block text-gray-700 font-semibold mb-1 text-xs tracking-wide uppercase"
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
                                placeholder="seu@email.com"
                                class="w-full border @error('email') border-red-500 focus:ring-red-500 @else border-gray-200 focus:ring-[#FF0000] @enderror rounded-[10px] pl-10 pr-4 py-2.5 focus:outline-none focus:ring-2 focus:border-transparent text-gray-800 placeholder-gray-400 bg-white text-sm shadow-sm transition-all"
                            >
                        </div>
                        
                        @error('email') 
                            <p class="text-red-500 text-sm mt-2">
                                {{ $message }}
                            </p> 
                        @enderror
                    </div>

                    <!-- Senha e Confirmar Senha (Lado a lado no MD) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-5">
                        
                        <!-- Senha -->
                        <div x-data="{ show: false }">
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
                                    :type="show ? 'text' : 'password'" 
                                    name="password" 
                                    required 
                                    placeholder="••••••••"
                                    class="w-full border @error('password') border-red-500 focus:ring-red-500 @else border-gray-200 focus:ring-[#FF0000] @enderror rounded-[10px] pl-10 pr-10 py-2.5 focus:outline-none focus:ring-2 focus:border-transparent text-gray-800 placeholder-gray-400 bg-white text-sm shadow-sm transition-all"
                                >
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 focus:outline-none">
                                    <!-- Olho Aberto/Fechado -->
                                    <svg x-show="!show" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    <svg x-show="show" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Confirmar Senha -->
                        <div x-data="{ show: false }">
                            <label 
                                for="password_confirmation" 
                                class="block text-gray-700 font-semibold mb-1.5 text-xs tracking-wide uppercase"
                            >
                                Confirmar Senha
                            </label>
                            
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                    <!-- Ícone de Escudo (Heroicons Solid) -->
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M2.166 4.9L9.03 1.62a1 1 0 01.94 0l6.864 3.28A1 1 0 0117.5 5.8v4.2c0 5.189-3.451 8.354-7.18 9.88a1 1 0 01-.64 0C5.95 18.354 2.5 15.19 2.5 10V5.8a1 1 0 01.666-.9zM10 4.144L5.333 6.375v3.625c0 3.73 2.378 6.13 4.667 7.394 2.289-1.264 4.667-3.664 4.667-7.394V6.375L10 4.144z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input 
                                    id="password_confirmation" 
                                    :type="show ? 'text' : 'password'" 
                                    name="password_confirmation" 
                                    required 
                                    placeholder="••••••••"
                                    class="w-full border @error('password_confirmation') border-red-500 focus:ring-red-500 @else border-gray-200 focus:ring-[#FF0000] @enderror rounded-[10px] pl-10 pr-10 py-2.5 focus:outline-none focus:ring-2 focus:border-transparent text-gray-800 placeholder-gray-400 bg-white text-sm shadow-sm transition-all"
                                >
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 focus:outline-none">
                                    <!-- Olho Aberto/Fechado -->
                                    <svg x-show="!show" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    <svg x-show="show" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- Botão Cadastrar Conta -->
                    <button 
                        type="submit"
                        class="w-full bg-[#FF0000] hover:bg-[#d90000] text-white font-bold py-3 rounded-[10px] transition duration-150 shadow-md hover:shadow-lg text-base flex items-center justify-center active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-[#FF0000]/50"
                    >
                        Cadastrar Conta
                    </button>

                    <!-- Link Entrar Agora -->
                    <div class="mt-5 text-center">
                        <p class="text-xs text-gray-500">
                            Já possui uma conta?
                            <a href="{{ route('login') }}" class="font-bold text-[#FF0000] hover:underline">
                                Entrar agora
                            </a>
                        </p>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-guest-layout>