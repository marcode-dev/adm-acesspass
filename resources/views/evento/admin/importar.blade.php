<div class="max-w-4xl mx-auto py-8 px-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-slate-900">Importar pessoas</h1>
        <p class="mt-2 text-sm text-slate-500">Envie um arquivo com os dados exportados da portaria. O sistema irá cadastrar ou ignorar registros duplicados com base em nome e turma.</p>

        <form action="{{ route('importacao.importar') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="evento_id" value="{{ $evento->id }}">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Arquivo CSV</label>
                <input type="file" name="arquivo" accept=".csv,.txt" class="w-full rounded-xl border border-slate-200 px-3 py-2" required>
            </div>
            <div class="rounded-xl bg-slate-50 p-4 text-sm text-slate-600">
                <p class="font-semibold text-slate-800">Formato esperado</p>
                <pre class="mt-2 whitespace-pre-wrap">nome,turma,telefone
Marcos,TDS,11999999999</pre>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="rounded-xl bg-[#00508f] px-4 py-2 text-white font-semibold">Importar</button>
                <a href="{{ route('eventos.admin.pessoas', $evento->id) }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">Ver pessoas cadastradas</a>
            </div>
        </form>
    </div>
</div>