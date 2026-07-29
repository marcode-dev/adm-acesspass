@extends('layouts.main')

@section('titulo', 'Novo Evento - Mídia')

@section('conteudo')
<div class="flex-1 p-8 overflow-y-auto bg-slate-50">
    
    <span class="text-xs font-semibold text-slate-400 mb-6 block">Criando: {{ $evento->nome }}</span>

    <div class="max-w-2xl mx-auto bg-white rounded-3xl border border-slate-200 p-8 shadow-xs">
        
        <h1 class="text-2xl font-bold text-slate-900 mb-8">Novo Evento</h1>

        <div class="flex items-center justify-start gap-12 border-b border-slate-200 pb-6 mb-10 relative">
            <div class="flex items-center gap-2 relative z-10 bg-white pr-4">
                <span class="w-6 h-6 rounded-full border border-slate-300 text-slate-500 flex items-center justify-center text-xs font-medium">1</span>
                <span class="text-sm font-medium text-slate-500">Básico</span>
            </div>
            
            <div class="flex items-center gap-2 relative z-10 bg-white px-4">
                <span class="w-6 h-6 rounded-full bg-[#0f4c81] text-white flex items-center justify-center text-xs font-bold">2</span>
                <span class="text-sm font-bold text-[#0f4c81]">Mídia</span>
            </div>
            <div class="absolute left-0 right-0 top-[11px] h-[1px] bg-slate-200 -z-0"></div>
        </div>

        <form action="{{ route('eventos.storeMidia', $evento->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="space-y-8">
                <div class="space-y-4">
                    <div class="flex items-center gap-2 border-l-4 border-[#0f4c81] pl-3">
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide">Foto de Capa do Evento</h2>
                    </div>
                    
                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-slate-500">Selecione uma foto marcante para o banner do seu evento</label>
                        
                        <div class="w-full border-2 border-dashed border-slate-300 rounded-2xl p-8 flex flex-col items-center justify-center bg-slate-50 hover:bg-slate-100/70 transition-all relative min-h-[220px]">
                            <input type="file" id="foto" name="foto" required accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20">
                            
                            <div id="upload-placeholder" class="text-center space-y-3 z-10">
                                <div class="w-12 h-12 bg-slate-200/70 rounded-full flex items-center justify-center mx-auto text-slate-500">
                                    <i data-lucide="camera" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <span class="text-sm font-bold text-slate-700 block">Clique ou arraste a foto aqui</span>
                                    <span class="text-xs text-slate-400 mt-1 block">Formatos recomendados: PNG, JPG (Máx. 5MB)</span>
                                </div>
                            </div>

                            <div id="upload-preview-container" class="absolute inset-0 w-full h-full rounded-2xl hidden overflow-hidden z-10 bg-white">
                                <img id="upload-preview" src="#" alt="Preview da capa" class="w-full h-full object-cover">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-6 border-t border-slate-100 mt-8">
                    <span class="text-xs text-slate-400">Etapa final</span>
                    
                    <button type="submit" class="bg-[#ff0000] text-white font-bold px-7 py-3.5 rounded-full flex items-center gap-2 text-xs uppercase tracking-wider shadow-md hover:bg-red-700 transition-colors">
                        SALVAR EVENTO E FINALIZAR <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const inputFoto = document.getElementById('foto');
        const placeholder = document.getElementById('upload-placeholder');
        const previewContainer = document.getElementById('upload-preview-container');
        const previewImg = document.getElementById('upload-preview');

        inputFoto.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.setAttribute('src', e.target.result);
                    placeholder.classList.add('hidden');
                    previewContainer.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endsection