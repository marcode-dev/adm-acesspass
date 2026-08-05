<main id="dashboardWorkspace" class="flex-1 p-8 overflow-y-auto space-y-8 w-full flex flex-col justify-between">
    <div class="space-y-8 flex-1">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Painel Administrativo</h1>
                <p class="text-sm text-slate-400">Visão executiva dos dados importados para {{ $evento->nome }}.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('eventos.admin.pessoas', $evento->id) }}" class="rounded-xl bg-[#00508f] px-4 py-2 text-white font-semibold">Ver pessoas</a>
                <a href="{{ route('eventos.admin.importar', $evento->id) }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">Importar arquivo</a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs flex justify-between items-start">
                <div class="space-y-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Total de Visitantes</span>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-extrabold text-[#0f4c81] tracking-tight">{{ $totalVisitantes ?? 0 }}</span>
                    </div>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl">
                    <i data-lucide="users" class="w-6 h-6 text-[#0f4c81]"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs flex justify-between items-start">
                <div class="space-y-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Horário de Maior Fluxo</span>
                    <div>
                        <span class="text-4xl font-extrabold text-slate-800 tracking-tight block">{{ $picoEntrada ?? '—' }}</span>
                        <span class="text-xs text-slate-400 font-semibold mt-1 block">Pico estimado</span>
                    </div>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl">
                    <i data-lucide="clock" class="w-6 h-6 text-slate-600"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs flex justify-between items-start">
                <div class="space-y-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Turma Líder</span>
                    <div>
                        <span class="text-4xl font-extrabold text-[#e30613] tracking-tight block">{{ $turmaLider ? $turmaLider->nome : 'Sem turma' }}</span>
                        <span class="text-xs text-slate-400 font-semibold mt-1 block">{{ $turmaLider ? $turmaLider->alunos_count . ' alunos' : 'Nenhum registro' }}</span>
                    </div>
                </div>
                <div class="p-3 bg-red-50 rounded-xl">
                    <i data-lucide="trophy" class="w-6 h-6 text-[#e30613]"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs lg:col-span-2 flex flex-col justify-between min-h-[340px]">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-xs font-bold text-slate-800 uppercase tracking-widest">Fluxo de Pessoas a cada 10 minutos</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Distribuição do volume de acessos em intervalos de 10 minutos</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 bg-red-50 text-[#e30613] font-bold text-[10px] px-3 py-1 rounded-full uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-[#e30613] animate-ping"></span> LIVE
                    </span>
                </div>

                <div class="w-full py-4 flex-1 flex flex-col justify-end">
                    @php
                        $labels = array_keys($porHora ?? []);
                        $values = array_values($porHora ?? []);
                        $maxVal = max(1, (int) collect($porHora ?? [])->max());
                        $chartWidth = 620;
                        $chartHeight = 260;
                        $paddingX = 28;
                        $paddingY = 24;
                        $innerWidth = $chartWidth - ($paddingX * 2);
                        $innerHeight = $chartHeight - ($paddingY * 2);
                        $stepX = count($labels) > 1 ? $innerWidth / (count($labels) - 1) : 0;
                        $points = [];

                        foreach ($labels as $index => $label) {
                            $value = (int) ($values[$index] ?? 0);
                            $x = $paddingX + ($index * $stepX);
                            $y = $chartHeight - $paddingY - (($value / $maxVal) * $innerHeight);
                            $points[] = ['label' => $label, 'value' => $value, 'x' => $x, 'y' => $y];
                        }

                        $linePath = collect($points)->map(fn ($point, $index) => ($index === 0 ? 'M' : 'L') . $point['x'] . ',' . $point['y'])->implode(' ');
                        $labelEvery = count($points) > 24 ? 6 : 1;
                    @endphp

                    @if(!empty($points) && array_sum(array_column($points, 'value')) > 0)
                        <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" class="w-full h-64">
                            <line x1="{{ $paddingX }}" y1="{{ $chartHeight - $paddingY }}" x2="{{ $chartWidth - $paddingX }}" y2="{{ $chartHeight - $paddingY }}" stroke="#cbd5e1" stroke-width="1" />
                            <line x1="{{ $paddingX }}" y1="{{ $paddingY }}" x2="{{ $paddingX }}" y2="{{ $chartHeight - $paddingY }}" stroke="#cbd5e1" stroke-width="1" />

                            @for($i = 0; $i < 4; $i++)
                                @php
                                    $gridY = $paddingY + ($innerHeight / 3) * $i;
                                @endphp
                                <line x1="{{ $paddingX }}" y1="{{ $gridY }}" x2="{{ $chartWidth - $paddingX }}" y2="{{ $gridY }}" stroke="#e2e8f0" stroke-width="1" stroke-dasharray="4 4" />
                            @endfor

                            <path d="{{ $linePath }}" fill="none" stroke="#00508f" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />

                            @foreach($points as $index => $point)
                                <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="5" fill="#ffffff" stroke="#00508f" stroke-width="2.5" />
                                @if($point['value'] > 0)
                                    <text x="{{ $point['x'] }}" y="{{ $point['y'] - 10 }}" text-anchor="middle" font-size="10" fill="#0f4c81" font-weight="700">{{ $point['value'] }}</text>
                                @endif
                                @if($index % $labelEvery === 0 || $loop->last)
                                    <text x="{{ $point['x'] }}" y="{{ $chartHeight - 8 }}" text-anchor="middle" font-size="11" fill="#64748b">{{ $point['label'] }}</text>
                                @endif
                            @endforeach
                        </svg>
                    @else
                        <div class="flex h-64 items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50 text-sm text-slate-500">
                            Ainda não há fluxo registrado para este evento.
                        </div>
                    @endif
                </div>

                <div class="mt-2 max-h-44 overflow-y-auto rounded-xl border border-slate-100 bg-slate-50 p-2">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs text-slate-500">
                        @foreach(($porHora ?? []) as $hora => $valor)
                            @if($valor > 0)
                                <div class="rounded-lg bg-white p-2.5 text-center border border-slate-200">
                                    <div class="font-semibold text-slate-500">{{ $hora }}</div>
                                    <div class="text-sm font-bold text-[#00508f] mt-0.5">{{ $valor }} {{ $valor == 1 ? 'pessoa' : 'pessoas' }}</div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between min-h-[340px]">
                <div>
                    <h2 class="text-xs font-bold text-slate-800 uppercase tracking-widest mb-6">Ranking de Turmas</h2>
                    <div class="space-y-4">
                        @php
                            $maxCount = max(1, (int) (optional($ranking ?? collect())->max('alunos_count') ?? 1));
                        @endphp
                        @forelse(($ranking ?? []) as $turma)
                            @php
                                $width = $maxCount > 0 ? round(($turma->alunos_count / $maxCount) * 100) : 0;
                            @endphp
                            <div class="space-y-1.5">
                                <div class="flex justify-between items-center text-xs font-semibold">
                                    <span class="text-slate-800">{{ $turma->nome }}</span>
                                    <span class="text-[#0f4c81] font-bold">{{ $turma->alunos_count }} {{ $turma->alunos_count == 1 ? 'aluno' : 'alunos' }}</span>
                                </div>
                                <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                    <div class="bg-[#00508f] h-full rounded-full transition-all duration-500" style="width: {{ max($width, $turma->alunos_count > 0 ? 5 : 0) }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Nenhuma turma cadastrada ainda.</p>
                        @endforelse
                    </div>
                </div>

                <a href="{{ route('eventos.admin.pessoas', $evento->id) }}" class="w-full text-center border border-slate-200 text-slate-600 font-bold py-2.5 rounded-xl text-xs uppercase tracking-wider hover:bg-slate-50 transition-colors mt-4 no-underline block">
                    Ver Pessoas Cadastradas
                </a>
            </div>
        </div>
    </div>

    <div class="w-full bg-[#f1f5f9] border border-slate-200 rounded-xl px-5 py-3.5 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 mt-8 gap-2 font-medium">
        <div class="flex items-center gap-2">
            <i data-lucide="info" class="w-4 h-4 text-slate-400"></i>
            <span>Dados atualizados com base nos registros importados.</span>
        </div>
        <div class="flex items-center gap-4">
            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-500 inline-block"></span> Servidor Ativo</span>
            <span class="flex items-center gap-1.5"><i data-lucide="shield-check" class="w-4 h-4 text-slate-500"></i> Dados Criptografados</span>
        </div>
    </div>
</main>