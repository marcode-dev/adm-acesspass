<div class="max-w-7xl mx-auto py-8 px-4 space-y-6">
    <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Pessoas cadastradas</h1>
            <p class="text-sm text-slate-500">Lista dos registros importados para este evento.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('eventos.admin.importar', $evento->id) }}" class="rounded-xl bg-[#00508f] px-4 py-2 text-white font-semibold">Importar arquivo</a>
            <a href="{{ route('eventos.admin', $evento->id) }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">Voltar ao painel</a>
        </div>
    </div>

    @if(session('sucesso'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('sucesso') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">Nome</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">Curso / Turma</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">Entrada</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($visitantes as $visitante)
                    <tr>
                        <td class="px-4 py-3 text-sm text-slate-700">{{ $visitante->nome }}</td>
                        <td class="px-4 py-3 text-sm text-slate-700">{{ $visitante->turma?->nome ?? 'Sem turma' }}</td>
                        <td class="px-4 py-3 text-sm text-slate-700">{{ $visitante->entrada ? $visitante->entrada : ($visitante->created_at ? $visitante->created_at->format('H:i') : '—') }}</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Cadastrado</span>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <div class="flex flex-wrap gap-2">
                                <button type="button" class="btn-editar rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">Editar</button>
                                <form action="{{ route('eventos.admin.pessoas.destroy', [$evento->id, $visitante->id]) }}" method="POST" onsubmit="return confirm('Deseja realmente excluir esta pessoa?');">
                                    @csrf
                                    <button type="submit" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Excluir</button>
                                </form>
                            </div>
                            <form action="{{ route('eventos.admin.pessoas.update', [$evento->id, $visitante->id]) }}" method="POST" class="mt-3 hidden edit-form">
                                @csrf
                                <div class="flex flex-col gap-2 md:flex-row">
                                    <input type="text" name="nome" value="{{ old('nome', $visitante->nome) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm" required>
                                    <select name="turma_id" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                                        <option value="">Sem turma</option>
                                        @foreach($turmas as $turma)
                                            <option value="{{ $turma->id }}" {{ old('turma_id', $visitante->turma_id) == $turma->id ? 'selected' : '' }}>{{ $turma->nome }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-lg bg-[#00508f] px-3 py-2 text-xs font-semibold text-white">Salvar</button>
                                    <button type="button" class="cancel-edit rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600">Cancelar</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-sm text-slate-500">Nenhuma pessoa cadastrada ainda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-editar').forEach(function (button) {
            button.addEventListener('click', function () {
                const form = button.closest('td').querySelector('.edit-form');
                if (form) {
                    form.classList.toggle('hidden');
                }
            });
        });

        document.querySelectorAll('.cancel-edit').forEach(function (button) {
            button.addEventListener('click', function () {
                const form = button.closest('form');
                if (form) {
                    form.classList.add('hidden');
                }
            });
        });
    });
</script>