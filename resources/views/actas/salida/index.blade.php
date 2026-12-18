<x-layouts.app title="Acta de Salida">
    <a href="{{ route('modules.actas') }}" class="text-sm font-medium text-brand-green hover:text-brand-green-dark">← Volver a Actas</a>

    <x-portada-modulo
        title="Acta de Salida"
        subtitle="Registra la salida de equipos a terceros (diagnóstico, reparación u otros) e imprime el formato con dos copias."
    >
        <x-slot:actions>
            <a href="{{ route('actas.salida.create') }}" class="inline-flex items-center justify-center rounded-lg bg-brand-green px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-green-dark">
                Nueva acta de salida
            </a>
        </x-slot:actions>
    </x-portada-modulo>

    @if (session('status'))
        <p class="mt-4 rounded-lg bg-brand-green-soft px-4 py-3 text-sm text-brand-green-dark">{{ session('status') }}</p>
    @endif

    @php($hayFiltros = $filtros['destino'] !== '' || $filtros['serial'] !== '')

    <form method="GET" action="{{ route('actas.salida') }}" class="registro-mayusculas borde-institucional mt-6 rounded-2xl p-[2px] shadow-sm">
        <div class="overflow-hidden rounded-[14px] bg-white">
            <div class="flex h-1.5">
                <div class="w-1/2 bg-brand-green"></div>
                <div class="w-1/2 bg-brand-red"></div>
            </div>
            <div class="px-3 py-2.5">
                <div class="mb-2 flex items-center justify-between gap-3">
                    <h2 class="text-sm font-semibold text-slate-800">Búsqueda rápida</h2>
                    <a href="{{ route('actas.salida') }}" class="text-xs font-medium text-brand-green hover:text-brand-green-dark">Limpiar</a>
                </div>
                <div class="flex flex-wrap items-center gap-2 sm:flex-nowrap">
                    <label class="sr-only" for="filtro-destino">Destino</label>
                    <input
                        id="filtro-destino"
                        type="text"
                        name="destino"
                        value="{{ $filtros['destino'] }}"
                        placeholder="Destino (empresa o persona)"
                        class="min-w-[12rem] flex-1 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm text-slate-900 outline-none focus:border-brand-green focus:ring-2 focus:ring-brand-green-soft"
                    >
                    <label class="sr-only" for="filtro-serial">Serial</label>
                    <input
                        id="filtro-serial"
                        type="text"
                        name="serial"
                        value="{{ $filtros['serial'] }}"
                        placeholder="Serial del equipo"
                        class="min-w-[12rem] flex-1 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm text-slate-900 outline-none focus:border-brand-green focus:ring-2 focus:ring-brand-green-soft"
                    >
                    <button type="submit" class="rounded-lg bg-brand-green px-4 py-1.5 text-sm font-semibold text-white hover:bg-brand-green-dark">Buscar</button>
                </div>
            </div>
        </div>
    </form>

    <section class="borde-institucional mt-6 rounded-2xl p-[2px] shadow-sm">
        <div class="overflow-hidden rounded-[14px] bg-white">
            <div class="flex h-1.5">
                <div class="w-1/2 bg-brand-green"></div>
                <div class="w-1/2 bg-brand-red"></div>
            </div>

            @if ($actas->isEmpty())
                <div class="px-6 py-12 text-center">
                    @if ($hayFiltros)
                        <p class="text-sm font-medium text-slate-700">No hay actas que coincidan con la búsqueda.</p>
                        <p class="mt-2 text-sm text-slate-500">Prueba con otro destino o serial, o limpia los filtros.</p>
                    @else
                        <p class="text-sm font-medium text-slate-700">Aún no hay actas de salida.</p>
                        <p class="mt-2 text-sm text-slate-500">Crea la primera para generar el formato imprimible.</p>
                    @endif
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-4 py-3 font-medium">Fecha</th>
                                <th class="px-4 py-3 font-medium">Destino</th>
                                <th class="px-4 py-3 font-medium">Entrega</th>
                                <th class="px-4 py-3 font-medium">Equipos</th>
                                <th class="px-4 py-3 font-medium"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($actas as $acta)
                                <tr class="text-slate-700">
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $acta->fecha?->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3">{{ $acta->destino }}</td>
                                    <td class="px-4 py-3">{{ $acta->entregado_por_nombre }}</td>
                                    <td class="px-4 py-3">
                                        {{ count($acta->equipos ?? []) }}
                                        <span class="block text-xs text-slate-400">{{ collect($acta->equipos ?? [])->pluck('serial')->filter()->map(fn ($serial) => \Illuminate\Support\Str::limit(str_replace("\n", ' | ', $serial), 40))->implode(', ') }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <a
                                            href="{{ route('actas.salida.formato', ['actaSalida' => $acta, 'preview' => 1]) }}"
                                            data-previsualizar-acta
                                            class="font-semibold text-slate-700 hover:text-slate-900"
                                        >Ver</a>
                                        <span class="mx-1 text-slate-300">|</span>
                                        <a href="{{ route('actas.salida.formato', $acta) }}" class="font-semibold text-brand-green hover:text-brand-green-dark">Imprimir</a>
                                        <span class="mx-1 text-slate-300">|</span>
                                        <a href="{{ route('actas.salida.edit', $acta) }}" class="font-semibold text-slate-600 hover:text-slate-900">Editar</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-100 px-4 py-3">
                    {{ $actas->links() }}
                </div>
            @endif
        </div>
    </section>

    @include('actas.partials.previsualizacion')
</x-layouts.app>
