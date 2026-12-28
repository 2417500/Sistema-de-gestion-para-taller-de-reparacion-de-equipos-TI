<x-app-layout>
    <div class="py-8 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Petición de Herramientas y Consumibles</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Busca por nombre, marca o modelo. Al solicitar, el sistema te asignará automáticamente un número de serie único disponible.
            </p>
        </div>

        @if(session('success'))
            <div class="p-4 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-700 text-emerald-800 dark:text-emerald-200 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 text-red-800 dark:text-red-200 text-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- Sección 1: Buscador y Lista de Solicitud --}}
        <section class="p-6 rounded-xl bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">1. Buscar y solicitar herramienta</h2>
                <span class="text-xs text-gray-500 dark:text-gray-400" id="contadorResultados">
                    {{ $catalogo->count() }} opción(es) disponible(s)
                </span>
            </div>

            <div class="relative">
                <input type="text"
                       id="buscadorHerramientas"
                       placeholder="Escribe el nombre, marca o modelo (ej. pasta, arctic, aire, steren)..."
                       autocomplete="off"
                       class="w-full rounded-lg border-gray-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white text-sm py-2.5 pl-4 pr-10 focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-zinc-800">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-zinc-800 text-sm">
                    <thead class="bg-gray-50 dark:bg-zinc-800/60 text-xs uppercase text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-4 py-3 text-left">Herramienta / Consumible</th>
                            <th class="px-4 py-3 text-left">Marca</th>
                            <th class="px-4 py-3 text-left">Modelo</th>
                            <th class="px-4 py-3 text-left">Tipo</th>
                            <th class="px-4 py-3 text-center">Disponibles</th>
                            <th class="px-4 py-3 text-right">Acción</th>
                        </tr>
                    </thead>
                    <tbody id="tablaCatalogo" class="divide-y divide-gray-200 dark:divide-zinc-800">
                        @forelse($catalogo as $item)
                            @php
                                $textoBusqueda = strtolower($item->nombre . ' ' . $item->marca . ' ' . ($item->modelo ?? ''));
                            @endphp
                            <tr class="fila-herramienta hover:bg-gray-50 dark:hover:bg-zinc-800/40 transition"
                                data-search="{{ $textoBusqueda }}">
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                    {{ $item->nombre }}
                                </td>
                                <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                                    {{ $item->marca }}
                                </td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                                    {{ $item->modelo ?: '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-xs uppercase px-2 py-0.5 rounded bg-gray-100 dark:bg-zinc-800 text-gray-600 dark:text-gray-300">
                                        {{ $item->tipo }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="text-xs font-semibold text-emerald-700 dark:text-emerald-400">
                                        {{ $item->disponibles }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('herramientas.solicitar') }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="nombre" value="{{ $item->nombre }}">
                                        <input type="hidden" name="marca" value="{{ $item->marca }}">
                                        <input type="hidden" name="modelo" value="{{ $item->modelo }}">
                                        <button type="submit"
                                            class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                                            Solicitar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">
                                    No hay herramientas ni consumibles disponibles en este momento.
                                </td>
                            </tr>
                        @endforelse
                        <tr id="sinResultados" class="hidden">
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">
                                No se encontraron herramientas que coincidan con tu búsqueda.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Sección 2: Mis Préstamos Activos --}}
        <section class="space-y-4">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">2. Mis herramientas prestadas actualmente</h2>

            @if($misPrestamos->isEmpty())
                <div class="p-6 rounded-xl bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 text-sm text-gray-500 dark:text-gray-400">
                    No tienes herramientas ni consumibles pendientes por devolver.
                </div>
            @else
                <div class="grid gap-4 md:grid-cols-2">
                    @foreach($misPrestamos as $prestamo)
                        @php $h = $prestamo->herramienta; @endphp
                        <div class="p-5 rounded-xl bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 shadow-sm space-y-4">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="inline-block px-2.5 py-0.5 text-xs font-mono font-semibold rounded bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">
                                        Serie: {{ $h->numero_serie }}
                                    </span>
                                    <h3 class="mt-2 font-semibold text-gray-900 dark:text-white">{{ $h->nombre }}</h3>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $h->marca }} {{ $h->modelo ? '— ' . $h->modelo : '' }} · Entregada: {{ $prestamo->fecha_prestamo?->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                                <span class="text-xs uppercase px-2 py-1 rounded bg-gray-100 dark:bg-zinc-800 text-gray-600 dark:text-gray-300">
                                    {{ $h->tipo }}
                                </span>
                            </div>

                            <form action="{{ route('herramientas.devolver', $prestamo) }}" method="POST" class="space-y-3">
                                @csrf
                                <p class="text-xs font-medium text-gray-700 dark:text-gray-300">
                                    Selecciona en qué estado regresas esta unidad:
                                </p>

                                <div class="grid grid-cols-3 gap-2">
                                    @if($h->tipo === 'consumible')
                                        <label class="cursor-pointer">
                                            <input type="radio" name="estado_devolucion" value="lleno" class="peer sr-only" required>
                                            <div class="text-center py-2 px-2 text-xs font-medium rounded-lg border border-gray-300 dark:border-zinc-700 peer-checked:bg-emerald-600 peer-checked:text-white peer-checked:border-emerald-600 transition">
                                                Lleno
                                            </div>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="estado_devolucion" value="medio" class="peer sr-only">
                                            <div class="text-center py-2 px-2 text-xs font-medium rounded-lg border border-gray-300 dark:border-zinc-700 peer-checked:bg-amber-500 peer-checked:text-white peer-checked:border-amber-500 transition">
                                                Medio
                                            </div>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="estado_devolucion" value="vacio" class="peer sr-only">
                                            <div class="text-center py-2 px-2 text-xs font-medium rounded-lg border border-gray-300 dark:border-zinc-700 peer-checked:bg-red-600 peer-checked:text-white peer-checked:border-red-600 transition">
                                                Vacío
                                            </div>
                                        </label>
                                    @else
                                        <label class="cursor-pointer">
                                            <input type="radio" name="estado_devolucion" value="bueno" class="peer sr-only" required>
                                            <div class="text-center py-2 px-2 text-xs font-medium rounded-lg border border-gray-300 dark:border-zinc-700 peer-checked:bg-emerald-600 peer-checked:text-white peer-checked:border-emerald-600 transition">
                                                Buen estado
                                            </div>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="estado_devolucion" value="desgaste" class="peer sr-only">
                                            <div class="text-center py-2 px-2 text-xs font-medium rounded-lg border border-gray-300 dark:border-zinc-700 peer-checked:bg-amber-500 peer-checked:text-white peer-checked:border-amber-500 transition">
                                                Con desgaste
                                            </div>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="estado_devolucion" value="danada" class="peer sr-only">
                                            <div class="text-center py-2 px-2 text-xs font-medium rounded-lg border border-gray-300 dark:border-zinc-700 peer-checked:bg-red-600 peer-checked:text-white peer-checked:border-red-600 transition">
                                                Dañada
                                            </div>
                                        </label>
                                    @endif
                                </div>

                                <input type="text" name="observaciones" maxlength="500"
                                    placeholder="Observaciones opcionales..."
                                    class="w-full rounded-lg border-gray-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white text-xs">

                                <button type="submit"
                                    class="w-full py-2 px-4 rounded-lg bg-zinc-900 dark:bg-emerald-600 text-white text-xs font-semibold hover:opacity-90 transition">
                                    Confirmar devolución
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('buscadorHerramientas');
            const filas = Array.from(document.querySelectorAll('.fila-herramienta'));
            const sinResultados = document.getElementById('sinResultados');
            const contador = document.getElementById('contadorResultados');

            const normalizar = (texto) =>
                texto.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

            input.addEventListener('input', () => {
                const termino = normalizar(input.value.trim());
                let visibles = 0;

                filas.forEach((fila) => {
                    const contenido = normalizar(fila.dataset.search || '');
                    const coincide = termino === '' || contenido.includes(termino);
                    fila.classList.toggle('hidden', !coincide);
                    if (coincide) visibles++;
                });

                sinResultados.classList.toggle('hidden', visibles > 0 || filas.length === 0);
                contador.textContent = `${visibles} opción(es) disponible(s)`;
            });
        });
    </script>
</x-app-layout>