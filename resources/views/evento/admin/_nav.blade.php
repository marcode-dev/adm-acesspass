@php($currentRoute = $currentRoute ?? '')

<nav class="mb-6 flex flex-wrap gap-2 rounded-2xl border border-slate-200 bg-white p-2 shadow-sm">
    <a href="{{ route('eventos.admin.analytics', $evento->id) }}"
       class="rounded-xl px-4 py-2 text-sm font-semibold transition {{ $currentRoute === 'eventos.admin.analytics' ? 'bg-[#00508f] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
        Analytics
    </a>

    <a href="{{ route('eventos.admin.pessoas', $evento->id) }}"
       class="rounded-xl px-4 py-2 text-sm font-semibold transition {{ $currentRoute === 'eventos.admin.pessoas' ? 'bg-[#00508f] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
        Pessoas importadas
    </a>

    <a href="{{ route('eventos.admin.importar', $evento->id) }}"
       class="rounded-xl px-4 py-2 text-sm font-semibold transition {{ $currentRoute === 'eventos.admin.importar' ? 'bg-[#00508f] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
        Importar arquivo
    </a>

    <a href="{{ route('eventos.admin', $evento->id) }}"
       class="rounded-xl px-4 py-2 text-sm font-semibold transition {{ $currentRoute === 'eventos.admin' ? 'bg-[#00508f] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
        Painel
    </a>
</nav>
