@extends('layouts.private')

@section('title', 'Petición de Herramientas')
@section('page-title', 'Banco Técnico // Petición de Herramientas')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 font-mono text-sm">

    @if (session('success'))
        <div class="bg-emerald-950/80 border border-emerald-500/50 text-emerald-300 p-4 rounded flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-rose-950/80 border border-rose-500/50 text-rose-300 p-4 rounded flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">error</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- CABECERA DE INSTRUCCIÓN -->
    <div class="noir-card bg-[#111318] p-6 border border-[#2d3038] flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div>
            <h1 class="text-white text-base font-bold uppercase tracking-wider">GESTIÓN DE HERRAMIENTAS // {{ Auth::user()->name }}</h1>
            <p class="text-[#8a8e9b] text-sm mt-1">Solicita instrumental de trabajo a Almacén y gestiona los préstamos en uso.</p>
        </div>
    </div>

    <!-- FORMULARIO DE NUEVA PETICIÓN MÚLTIPLE DE HERRAMIENTAS -->
    <div class="noir-card bg-[#111318] p-6 border border-[#2d3038] space-y-4">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 border-b border-[#2d3038] pb-3">
            <h2 class="text-white font-bold text-sm uppercase flex items-center gap-2">
                <span class="material-symbols-outlined text-[#ffb800] text-base">handyman</span>
                <span>1. NUEVA PETICIÓN DE HERRAMIENTAS (MÚLTIPLE)</span>
            </h2>
            <button type="button" id="btn_add_herramienta" class="px-3 py-1 bg-[#ffb800]/20 text-[#ffb800] border border-[#ffb800]/40 font-bold rounded hover:bg-[#ffb800]/30 transition-colors text-xs">
                + AGREGAR OTRA HERRAMIENTA
            </button>
        </div>

        <form action="{{ route('banco.herramientas.solicitar') }}" method="POST" id="form_peticion_herramientas" class="space-y-4">
            @csrf

            <div id="contenedor_herramientas" class="space-y-3">
                <div class="fila-herramienta grid grid-cols-1 sm:grid-cols-12 gap-3 items-start">
                    <div class="sm:col-span-8 relative">
                        <label class="block text-[#8a8e9b] mb-1 font-bold uppercase text-sm">BUSCAR Y SELECCIONAR HERRAMIENTA:</label>

                        <!-- ID oculto que se envía al servidor -->
                        <input type="hidden" name="items_id[]" class="input_item_id" required>

                        <!-- Caja de búsqueda -->
                        <div class="flex gap-2">
                            <input type="text"
                                   autocomplete="off"
                                   placeholder="Escribe nombre, marca o modelo..."
                                   class="input_busqueda_h w-full bg-[#0d0f12] border border-[#2d3038] rounded p-2.5 text-white focus:border-[#ffb800] outline-none">
                            <button type="button"
                                    onclick="limpiarSeleccion(this)"
                                    class="btn_limpiar_h hidden px-3 bg-[#1a1c23] text-[#ffb800] border border-[#2d3038] hover:border-[#ffb800] rounded text-xs font-bold uppercase whitespace-nowrap">
                                CAMBIAR
                            </button>
                        </div>

                        <!-- Etiqueta de herramienta seleccionada -->
                        <div class="seleccion_actual hidden mt-1.5 text-xs text-emerald-400 font-bold"></div>

                        <!-- Lista de coincidencias con botón SELECCIONAR -->
                        <div class="resultados_busqueda hidden absolute z-30 left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-[#0d0f12] border border-[#ffb800]/50 rounded shadow-xl divide-y divide-[#2d3038]">
                            @foreach($catHerramientas as $h)
                                <div class="opcion_h p-2.5 flex items-center justify-between gap-2 hover:bg-[#16181f] transition-colors"
                                     data-id="{{ $h->id }}"
                                     data-nombre="{{ $h->nombre }}"
                                     data-stock="{{ $h->stock_actual }}"
                                     data-search="{{ strtolower($h->nombre) }}">
                                    <div class="min-w-0">
                                        <div class="text-white font-bold text-xs truncate">{{ $h->nombre }}</div>
                                        <div class="text-[#8a8e9b] text-[11px]">Stock Disp: <span class="text-emerald-400 font-bold">{{ $h->stock_actual }}</span></div>
                                    </div>
                                    <button type="button"
                                            onclick="seleccionarHerramienta(this)"
                                            class="px-3 py-1 bg-[#ffb800] text-[#0d0f12] hover:bg-white font-bold text-[11px] uppercase rounded whitespace-nowrap transition-colors">
                                        SELECCIONAR
                                    </button>
                                </div>
                            @endforeach
                            <div class="sin_coincidencias hidden p-3 text-center text-[#8a8e9b] text-xs uppercase">
                                Sin coincidencias en el catálogo.
                            </div>
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label class="block text-[#8a8e9b] mb-1 font-bold uppercase text-sm">CANTIDAD:</label>
                        <input type="number" name="cantidades[]" value="1" min="1" required class="cant_herramienta w-full bg-[#0d0f12] border border-[#2d3038] rounded p-2.5 text-white focus:border-[#ffb800]">
                    </div>

                    <div class="sm:col-span-1 text-right sm:pt-6">
                        <button type="button" onclick="eliminarFilaHerramienta(this)" class="btn_eliminar_h hidden w-full py-2.5 bg-red-500/20 text-red-400 border border-red-500/40 rounded hover:bg-red-500/30 font-bold">
                            ✕
                        </button>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-[#2d3038] text-right">
                <button type="submit" class="px-6 py-2.5 bg-[#ffb800] text-[#0d0f12] font-bold uppercase tracking-wider hover:bg-white transition-colors">
                    ENVIAR PETICIÓN A ADMIN
                </button>
            </div>
        </form>
    </div>

    <!-- ESTADO DE PETICIONES Y CONTROL DE PRÉSTAMOS -->
    <div class="noir-card bg-[#111318] p-6 border border-[#2d3038] space-y-4">
        <h2 class="text-white font-bold text-sm uppercase flex items-center gap-2 border-b border-[#2d3038] pb-3">
            <span class="material-symbols-outlined text-[#ffb800] text-base">fact_check</span>
            <span>2. ESTADO DE PETICIONES Y CONTROL DE PRÉSTAMOS</span>
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#182238] text-white uppercase text-xs border-b border-[#2d3038]">
                        <th class="p-3">ARTÍCULO / TIPO</th>
                        <th class="p-3 whitespace-nowrap">CANTIDAD</th>
                        <th class="p-3 whitespace-nowrap">ESTADO ACTUAL</th>
                        <th class="p-3 text-right whitespace-nowrap">ACCIONES TÉCNICO</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#2d3038] text-white">
                    {{-- 1. HERRAMIENTAS (SE PRESTAN Y SE DEVUELVEN) --}}
                    @foreach($misPrestamos as $p)
                        <tr class="hover:bg-[#16181f]/50 transition-colors">
                            <td class="p-3 text-white font-bold">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2 py-0.5 text-[10px] font-bold bg-blue-950/70 text-blue-300 border border-blue-500/40 rounded uppercase whitespace-nowrap">HERRAMIENTA</span>
                                    <span>{{ $p->herramienta_nombre }}</span>
                                    @if(!empty($p->numero_serie_asignado))
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-[#ffb800]/15 text-[#ffb800] border border-[#ffb800]/40 rounded whitespace-nowrap">
                                            {{ $p->numero_serie_asignado }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-3 text-[#ffb800] font-bold whitespace-nowrap">{{ $p->cantidad }} pza(s)</td>
                            <td class="p-3 whitespace-nowrap">
                                @if($p->estado === 'PENDIENTE_ADMIN')
                                    <span class="inline-block px-2.5 py-1 bg-amber-950/60 border border-amber-500/50 text-amber-400 text-xs uppercase font-bold rounded whitespace-nowrap">ESPERANDO APROBACIÓN ADMIN</span>
                                @elseif($p->estado === 'AUTORIZADO_ADMIN')
                                    <span class="inline-block px-2.5 py-1 bg-blue-950/60 border border-blue-500/50 text-blue-400 text-xs uppercase font-bold rounded whitespace-nowrap">AUTORIZADO / ESPERA ALMACÉN</span>
                                @elseif($p->estado === 'ENVIADO_TECNICO')
                                    <span class="inline-block px-2.5 py-1 bg-indigo-950/60 border border-indigo-500/50 text-indigo-400 text-xs uppercase font-bold rounded whitespace-nowrap">ENVIADO POR ALMACÉN</span>
                                @elseif($p->estado === 'EN_USO')
                                    <span class="inline-block px-2.5 py-1 bg-emerald-950/60 border border-emerald-500/50 text-emerald-400 text-xs uppercase font-bold rounded whitespace-nowrap">HERRAMIENTA EN USO</span>
                                @endif
                            </td>
                            <td class="p-3 whitespace-nowrap">
                                <div class="flex gap-2 justify-end items-center">
                                    @if($p->estado === 'ENVIADO_TECNICO')
                                        <form action="{{ route('banco.herramientas.recibir', $p->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-3 py-1.5 text-xs uppercase rounded transition-colors whitespace-nowrap">
                                                RECIBIR HERRAMIENTAS
                                            </button>
                                        </form>
                                    @else
                                        <button disabled class="bg-[#1a1c23] text-[#5c606e] font-bold px-3 py-1.5 text-xs uppercase border border-[#2d3038] rounded cursor-not-allowed whitespace-nowrap">
                                            RECIBIR HERRAMIENTAS
                                        </button>
                                    @endif

                                    @if($p->estado === 'EN_USO')
                                        <button type="button"
                                                onclick="abrirModalDevolucion('{{ route('banco.herramientas.devolver', $p->id) }}', '{{ addslashes($p->herramienta_nombre) }}')"
                                                class="bg-rose-600 hover:bg-rose-500 text-white font-bold px-3 py-1.5 text-xs uppercase rounded transition-colors whitespace-nowrap">
                                            REGRESAR HERRAMIENTAS
                                        </button>
                                    @else
                                        <button disabled class="bg-[#1a1c23] text-[#5c606e] font-bold px-3 py-1.5 text-xs uppercase border border-[#2d3038] rounded cursor-not-allowed whitespace-nowrap">
                                            REGRESAR HERRAMIENTAS
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    {{-- 2. REFACCIONES (CONSUMO EN ORDEN, NO SE DEVUELVEN) --}}
                    @foreach($misRefacciones as $r)
                        <tr class="hover:bg-[#16181f]/50 transition-colors">
                            <td class="p-3 text-white font-bold">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2 py-0.5 text-[10px] font-bold bg-purple-950/70 text-purple-300 border border-purple-500/40 rounded uppercase whitespace-nowrap">REFACCIÓN</span>
                                    <span>{{ $r->refaccion_nombre }}</span>
                                    @if(!empty($r->codigo_servicio))
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-[#1a1c23] text-[#8a8e9b] border border-[#2d3038] rounded whitespace-nowrap">
                                            {{ $r->codigo_servicio }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-3 text-[#ffb800] font-bold whitespace-nowrap">{{ $r->cantidad }} pza(s)</td>
                            <td class="p-3 whitespace-nowrap">
                                @if(in_array($r->estado, ['PENDIENTE', 'APROBADO', 'ENVIADO_TECNICO', 'DESPACHADO']))
                                    <span class="inline-block px-2.5 py-1 bg-indigo-950/60 border border-indigo-500/50 text-indigo-400 text-xs uppercase font-bold rounded whitespace-nowrap">{{ $r->estado }}</span>
                                @elseif($r->estado === 'RECIBIDO_CONSUMO')
                                    <span class="inline-block px-2.5 py-1 bg-emerald-950/60 border border-emerald-500/50 text-emerald-400 text-xs uppercase font-bold rounded whitespace-nowrap">RECIBIDA / EN EQUIPO</span>
                                @else
                                    <span class="inline-block px-2.5 py-1 bg-[#1a1c23] border border-[#2d3038] text-[#8a8e9b] text-xs uppercase font-bold rounded whitespace-nowrap">{{ $r->estado }}</span>
                                @endif
                            </td>
                            <td class="p-3 whitespace-nowrap">
                                <div class="flex gap-2 justify-end items-center">
                                    @if(in_array($r->estado, ['PENDIENTE', 'APROBADO', 'ENVIADO_TECNICO', 'DESPACHADO']))
                                        <form action="{{ route('banco.refacciones.recibir', $r->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-3 py-1.5 text-xs uppercase rounded transition-colors whitespace-nowrap">
                                                RECIBIR REFACCIÓN
                                            </button>
                                        </form>
                                    @else
                                        <button disabled class="bg-[#1a1c23] text-[#5c606e] font-bold px-3 py-1.5 text-xs uppercase border border-[#2d3038] rounded cursor-not-allowed whitespace-nowrap">
                                            REFACCIÓN RECIBIDA
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    @if($misPrestamos->isEmpty() && $misRefacciones->isEmpty())
                        <tr>
                            <td colspan="4" class="p-6 text-center text-[#8a8e9b] uppercase">No tienes peticiones activas de herramientas ni refacciones.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const normalizarTexto = (txt) => (txt || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

function vincularBuscador(fila) {
    const input = fila.querySelector('.input_busqueda_h');
    const lista = fila.querySelector('.resultados_busqueda');
    const opciones = Array.from(fila.querySelectorAll('.opcion_h'));
    const sinRes = fila.querySelector('.sin_coincidencias');

    const filtrar = () => {
        const q = normalizarTexto(input.value.trim());
        let visibles = 0;

        opciones.forEach(op => {
            const match = q === '' || normalizarTexto(op.dataset.search).includes(q);
            op.classList.toggle('hidden', !match);
            if (match) visibles++;
        });

        sinRes.classList.toggle('hidden', visibles > 0);
        lista.classList.remove('hidden');
    };

    input.addEventListener('focus', () => {
        if (!input.readOnly) filtrar();
    });
    input.addEventListener('input', filtrar);
}

function seleccionarHerramienta(btn) {
    const opcion = btn.closest('.opcion_h');
    const fila = btn.closest('.fila-herramienta');

    fila.querySelector('.input_item_id').value = opcion.dataset.id;
    const input = fila.querySelector('.input_busqueda_h');
    input.value = opcion.dataset.nombre;
    input.readOnly = true;

    const tag = fila.querySelector('.seleccion_actual');
    tag.textContent = `SELECCIONADA: ${opcion.dataset.nombre} (Stock Disp: ${opcion.dataset.stock})`;
    tag.classList.remove('hidden');

    fila.querySelector('.btn_limpiar_h').classList.remove('hidden');
    fila.querySelector('.resultados_busqueda').classList.add('hidden');
}

function limpiarSeleccion(btn) {
    const fila = btn.closest('.fila-herramienta');
    fila.querySelector('.input_item_id').value = '';
    const input = fila.querySelector('.input_busqueda_h');
    input.value = '';
    input.readOnly = false;
    input.focus();

    fila.querySelector('.seleccion_actual').classList.add('hidden');
    btn.classList.add('hidden');
}

// Cerrar dropdown si el usuario hace clic fuera
document.addEventListener('click', (e) => {
    document.querySelectorAll('.fila-herramienta').forEach(fila => {
        if (!fila.contains(e.target)) {
            fila.querySelector('.resultados_busqueda').classList.add('hidden');
        }
    });
});

// Inicializar la primera fila
document.querySelectorAll('.fila-herramienta').forEach(vincularBuscador);

// Agregar nueva fila
document.getElementById('btn_add_herramienta').addEventListener('click', function() {
    const contenedor = document.getElementById('contenedor_herramientas');
    const primeraFila = contenedor.querySelector('.fila-herramienta');
    const nuevaFila = primeraFila.cloneNode(true);

    nuevaFila.querySelector('.input_item_id').value = '';
    const input = nuevaFila.querySelector('.input_busqueda_h');
    input.value = '';
    input.readOnly = false;

    nuevaFila.querySelector('.seleccion_actual').classList.add('hidden');
    nuevaFila.querySelector('.btn_limpiar_h').classList.add('hidden');
    nuevaFila.querySelector('.resultados_busqueda').classList.add('hidden');
    nuevaFila.querySelector('.cant_herramienta').value = 1;
    nuevaFila.querySelector('.btn_eliminar_h').classList.remove('hidden');

    vincularBuscador(nuevaFila);
    contenedor.appendChild(nuevaFila);
});

function eliminarFilaHerramienta(btn) {
    btn.closest('.fila-herramienta').remove();
}

// Validar antes de enviar que todas las filas tengan una herramienta seleccionada
document.getElementById('form_peticion_herramientas').addEventListener('submit', function(e) {
    const ids = Array.from(this.querySelectorAll('.input_item_id'));
    if (ids.some(el => !el.value)) {
        e.preventDefault();
        alert('Por favor busca y presiona el botón SELECCIONAR en cada fila antes de enviar la petición.');
    }
});
</script>

<!-- MODAL DEVOLUCIÓN DE HERRAMIENTA -->
<div id="modal_devolucion" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 font-mono">
    <div class="w-full max-w-md bg-[#111318] border border-[#ffb800]/60 rounded p-6 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between border-b border-[#2d3038] pb-3">
            <h3 class="text-white font-bold text-sm uppercase">REGISTRAR ESTADO AL DEVOLVER</h3>
            <button type="button" onclick="cerrarModalDevolucion()" class="text-[#8a8e9b] hover:text-white font-bold">✕</button>
        </div>

        <p id="modal_dev_nombre" class="text-[#ffb800] text-xs font-bold uppercase"></p>

        <form id="form_modal_devolucion" method="POST" class="space-y-4" onsubmit="return validarDevolucion()">
            @csrf
            <input type="hidden" name="estado_devolucion" id="estado_devolucion_input" value="">

            <div class="grid grid-cols-3 gap-2">
                <button type="button" data-estado="bien" onclick="seleccionarEstadoDev('bien')"
                        class="btn-estado-dev py-2.5 px-2 text-xs font-bold uppercase rounded border border-[#2d3038] bg-[#0d0f12] text-[#8a8e9b] hover:border-emerald-500 transition cursor-pointer">
                    BIEN / LLENO
                </button>
                <button type="button" data-estado="medio" onclick="seleccionarEstadoDev('medio')"
                        class="btn-estado-dev py-2.5 px-2 text-xs font-bold uppercase rounded border border-[#2d3038] bg-[#0d0f12] text-[#8a8e9b] hover:border-amber-400 transition cursor-pointer">
                    MEDIO
                </button>
                <button type="button" data-estado="vacio" onclick="seleccionarEstadoDev('vacio')"
                        class="btn-estado-dev py-2.5 px-2 text-xs font-bold uppercase rounded border border-[#2d3038] bg-[#0d0f12] text-[#8a8e9b] hover:border-rose-500 transition cursor-pointer">
                    VACÍO / DAÑADA
                </button>
            </div>

            <p id="error_estado_dev" class="hidden text-rose-400 text-xs font-bold uppercase">
                Selecciona una opción antes de confirmar.
            </p>

            <div>
                <label class="block text-[#8a8e9b] text-xs font-bold uppercase mb-1">OBSERVACIONES (OPCIONAL):</label>
                <textarea name="observaciones_devolucion" id="observaciones_dev_input" rows="2" maxlength="500"
                          placeholder="Ej. Queda poco producto, cable con desgaste..."
                          class="w-full bg-[#0d0f12] border border-[#2d3038] rounded p-2 text-white text-xs focus:border-[#ffb800] outline-none"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-[#2d3038]">
                <button type="button" onclick="cerrarModalDevolucion()"
                        class="px-4 py-2 bg-[#1a1c23] text-[#8a8e9b] hover:text-white border border-[#2d3038] rounded text-xs font-bold uppercase">
                    CANCELAR
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-[#ffb800] text-[#0d0f12] hover:bg-white rounded text-xs font-bold uppercase transition-colors">
                    CONFIRMAR DEVOLUCIÓN
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function seleccionarEstadoDev(valor) {
    document.getElementById('estado_devolucion_input').value = valor;
    document.getElementById('error_estado_dev').classList.add('hidden');

    const estilosActivos = {
        bien:  ['bg-emerald-600', 'text-white', 'border-emerald-500'],
        medio: ['bg-amber-500', 'text-[#0d0f12]', 'border-amber-400'],
        vacio: ['bg-rose-600', 'text-white', 'border-rose-500']
    };

    document.querySelectorAll('.btn-estado-dev').forEach(btn => {
        btn.classList.remove('bg-emerald-600', 'bg-amber-500', 'bg-rose-600', 'text-white', 'text-[#0d0f12]', 'border-emerald-500', 'border-amber-400', 'border-rose-500');
        btn.classList.add('bg-[#0d0f12]', 'text-[#8a8e9b]', 'border-[#2d3038]');

        if (btn.dataset.estado === valor) {
            btn.classList.remove('bg-[#0d0f12]', 'text-[#8a8e9b]', 'border-[#2d3038]');
            btn.classList.add(...estilosActivos[valor]);
        }
    });
}

function abrirModalDevolucion(url, nombre) {
    document.getElementById('form_modal_devolucion').action = url;
    document.getElementById('modal_dev_nombre').textContent = 'HERRAMIENTA: ' + nombre;
    document.getElementById('estado_devolucion_input').value = '';
    document.getElementById('observaciones_dev_input').value = '';
    document.getElementById('error_estado_dev').classList.add('hidden');

    document.querySelectorAll('.btn-estado-dev').forEach(btn => {
        btn.classList.remove('bg-emerald-600', 'bg-amber-500', 'bg-rose-600', 'text-white', 'text-[#0d0f12]', 'border-emerald-500', 'border-amber-400', 'border-rose-500');
        btn.classList.add('bg-[#0d0f12]', 'text-[#8a8e9b]', 'border-[#2d3038]');
    });

    document.getElementById('modal_devolucion').classList.remove('hidden');
}

function cerrarModalDevolucion() {
    document.getElementById('modal_devolucion').classList.add('hidden');
}

function validarDevolucion() {
    if (!document.getElementById('estado_devolucion_input').value) {
        document.getElementById('error_estado_dev').classList.remove('hidden');
        return false;
    }
    return true;
}
</script>
@endsection