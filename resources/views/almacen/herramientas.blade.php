<x-app-layout>
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Almacén — Historial y Bajas de Herramientas</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Revisa en qué estado devuelven los técnicos cada unidad por número de serie y da de baja las que ya estén agotadas o dañadas.
            </p>
        </div>

        @if(session('success'))
            <div class="p-4 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-700 text-emerald-800 dark:text-emerald-200 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tabla 1: Historial de Devoluciones --}}
        <section class="space-y-4">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Historial de devoluciones</h2>

            <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-zinc-800 bg-white dark:bg-zinc-900">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-zinc-800 text-sm">
                    <thead class="bg-gray-50 dark:bg-zinc-800/60 text-xs uppercase text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-4 py-3 text-left">Serie / ID</th>
                            <th class="px-4 py-3 text-left">Herramienta</th>
                            <th class="px-4 py-3 text-left">Técnico</th>
                            <th class="px-4 py-3 text-left">Estado devuelto</th>
                            <th class="px-4 py-3 text-left">Observaciones</th>
                            <th class="px-4 py-3 text-left">Fecha</th>
                            <th class="px-4 py-3 text-right">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-zinc-800">
                        @forelse($devoluciones as $dev)
                            @php
                                $estado = $dev->estado_devolucion;
                                $badgeClass = match($estado) {
                                    'lleno', 'bueno' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
                                    'medio', 'desgaste' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
                                    default => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300',
                                };
                            @endphp
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs font-semibold text-gray-900 dark:text-white">
                                    {{ $dev->herramienta->numero_serie }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900 dark:text-white">{{ $dev->herramienta->nombre }}</div>
                                    <div class="text-xs text-gray-500">{{ $dev->herramienta->marca }} {{ $dev->herramienta->modelo }}</div>
                                </td>
                                <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $dev->tecnico->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded uppercase {{ $badgeClass }}">
                                        {{ $estado ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400">
                                    {{ $dev->observaciones ?: '—' }}
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500">
                                    {{ $dev->fecha_devolucion?->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if($dev->herramienta->estado_inventario !== 'baja')
                                        <form action="{{ route('almacen.herramientas.baja', $dev->herramienta) }}" method="POST"
                                              class="inline-flex items-center gap-2"
                                              onsubmit="return confirm('¿Dar de baja definitivamente la unidad {{ $dev->herramienta->numero_serie }}? Ya no aparecerá para los técnicos.');">
                                            @csrf
                                            <input type="text" name="motivo_baja" required placeholder="Motivo de baja"
                                                class="w-36 rounded-lg border-gray-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white text-xs py-1">
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">
                                                Dar de baja
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs font-medium text-gray-400">Ya dada de baja</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500 text-sm">
                                    Aún no hay devoluciones registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>{{ $devoluciones->links() }}</div>
        </section>

        {{-- Tabla 2: Historial de Bajas --}}
        <section class="space-y-4">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Historial de herramientas dadas de baja</h2>

            <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-zinc-800 bg-white dark:bg-zinc-900">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-zinc-800 text-sm">
                    <thead class="bg-gray-50 dark:bg-zinc-800/60 text-xs uppercase text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-4 py-3 text-left">Serie / ID</th>
                            <th class="px-4 py-3 text-left">Herramienta</th>
                            <th class="px-4 py-3 text-left">Motivo de baja</th>
                            <th class="px-4 py-3 text-left">Responsable</th>
                            <th class="px-4 py-3 text-left">Fecha de baja</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-zinc-800">
                        @forelse($bajas as $baja)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs font-semibold text-red-600 dark:text-red-400">
                                    {{ $baja->numero_serie }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900 dark:text-white">{{ $baja->nombre }}</div>
                                    <div class="text-xs text-gray-500">{{ $baja->marca }} {{ $baja->modelo }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-700 dark:text-gray-300">{{ $baja->motivo_baja }}</td>
                                <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400">{{ $baja->dadaDeBajaPor->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-xs text-gray-500">{{ $baja->fecha_baja?->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500 text-sm">
                                    No hay herramientas dadas de baja todavía.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>{{ $bajas->links() }}</div>
        </section>
    </div>
</x-app-layout>