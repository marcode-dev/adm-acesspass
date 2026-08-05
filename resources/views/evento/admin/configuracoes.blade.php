<form action="{{ route('eventos.admin.configuracoes.update', $evento->id) }}" method="POST" enctype="multipart/form-data" id="formAdminEvento">
                @csrf
                @method('PUT')

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-[#1e293b]">Painel de Administração</h1>
                        <p class="text-sm text-[#64748b] mt-1">Controle total sobre as configurações, acessos e identidade visual do seu evento.</p>
                    </div>
                    <div class="flex items-center gap-3 self-end sm:self-auto">
                        <button type="button" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-[#cbd5e1] text-[#64748b] font-medium text-sm rounded-lg hover:bg-slate-50 transition-colors shadow-sm">
                            <i data-lucide="file-text" class="w-4 h-4"></i>
                            LOGS
                        </button>
                        <button type="submit" id="btnSalvarTudo" class="flex items-center gap-2 px-5 py-2.5 bg-[#FF0000] text-white font-medium text-sm rounded-lg hover:bg-[#d90000] transition-colors shadow-sm">
                            <i data-lucide="save" class="w-4 h-4"></i>
                            SALVAR TUDO
                        </button>
                        <button type="button" id="btnExcluirEvento" class="flex items-center gap-2 px-5 py-2.5 bg-[#c81f2f] text-white font-medium text-sm rounded-lg hover:bg-[#a10e21] transition-colors shadow-sm">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                            EXCLUIR EVENTO
                        </button>
                    </div>
                </div>

                <input type="file" name="foto_capa" id="hiddenFileInput" class="hidden" accept="image/*">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex flex-col gap-6">
                        <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                            <i data-lucide="info" class="w-5 h-5 text-blue-600"></i>
                            <h2 class="text-lg font-bold text-[#1e293b]">Informações Gerais</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="flex flex-col gap-2 md:col-span-2">
                                <label for="nomeEvento" class="text-sm font-semibold text-[#334155]">Nome do Evento</label>
                                <input type="text" id="nomeEvento" name="nome" value="{{ $evento->nome }}" class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 text-sm text-[#1e293b]">
                            </div>

                            <div class="flex flex-col gap-2">
                                <label for="dataInicio" class="text-sm font-semibold text-[#334155]">Data do Evento</label>
                                <input type="date" id="dataInicio" name="data" value="{{ \Carbon\Carbon::parse($evento->data)->format('Y-m-d') }}" class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 text-sm text-[#1e293b]">
                            </div>

                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-semibold text-[#334155]">Status Atual</label>
                                <select name="status" class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 text-sm text-[#1e293b]">
                                    <option value="agendado" {{ $evento->status == 'agendado' ? 'selected' : '' }}>Agendado</option>
                                    <option value="ativo" {{ $evento->status == 'ativo' ? 'selected' : '' }}>Ativo</option>
                                    <option value="finalizado" {{ $evento->status == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                                </select>
                            </div>

                            <div class="flex flex-col gap-2">
                                <label for="limiteCapacidade" class="text-sm font-semibold text-[#334155]">Limite de Capacidade</label>
                                <div class="relative w-full">
                                    <input type="number" id="limiteCapacidade" name="capacidade" value="{{ $evento->capacidade }}" class="w-full px-3.5 py-2 pr-16 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 text-sm text-[#1e293b]">
                                    <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-sm text-[#64748b] pointer-events-none select-none">pessoas</span>
                                </div>
                            </div>

                            <div class="flex flex-col gap-2">
                                <label for="local" class="text-sm font-semibold text-[#334155]">Local / Auditório</label>
                                <input type="text" id="local" name="local" value="{{ $evento->local }}" class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 text-sm text-[#1e293b]">
                            </div>

                            <div class="flex flex-col gap-2 md:col-span-2">
                                <label for="descricao" class="text-sm font-semibold text-[#334155]">Descrição / Notas</label>
                                <textarea id="descricao" name="descricao" rows="4" class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 text-sm text-[#1e293b] resize-none">{{ $evento->descricao }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-6 h-fit">
                        
                        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex flex-col gap-6">
                            <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                                <i data-lucide="image" class="w-5 h-5 text-blue-600"></i>
                                <h2 class="text-lg font-bold text-[#1e293b]">Mídias e Visual</h2>
                            </div>

                            <div class="flex flex-col gap-3">
                                <label class="text-sm font-semibold text-[#334155]">Banner Principal (Hero)</label>
                                <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row gap-4 items-start sm:items-center lg:items-start xl:items-center">
                                    <div class="w-32 h-20 bg-slate-800 rounded-lg flex items-center justify-center flex-shrink-0 border border-slate-700 overflow-hidden relative group">
                                        <div class="absolute inset-0 bg-cover bg-center opacity-60" 
                                             style="background-image: url('{{ $evento->foto_capa ? asset('images/eventos/' . $evento->foto_capa) : ( $evento->imagem ? asset('images/eventos/' . $evento->imagem) : ( $evento->foto ? asset($evento->foto) : 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=150&auto=format&fit=crop' ) ) }}');">
                                        </div>
                                        <i data-lucide="server" class="w-6 h-6 text-white relative z-10 opacity-80"></i>
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <button type="button" class="btnTriggerUpload text-left font-bold text-sm text-[#00508f] hover:underline">Substituir Banner</button>
                                        <p class="text-xs text-[#64748b]">Formatos recomendados: JPG, PNG, Máx 5MB</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 bg-[#f0f7ff] border border-[#bcdbf7] rounded-xl p-4 flex gap-3">
                                <i data-lucide="info" class="w-5 h-5 text-[#00508f] flex-shrink-0 mt-0.5"></i>
                                <p class="text-xs text-[#00508f] leading-relaxed">
                                    As imagens enviadas aqui serão exibidas automaticamente nas telas de recepção e nos e-mails de confirmação.
                                </p>
                            </div>
                        </div>

                       

                    </div>
                </div>
            </form>

            <form id="formExcluirEvento" action="{{ route('eventos.destroy', $evento->id) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>