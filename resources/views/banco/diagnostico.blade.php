@extends('layouts.private')

@section('title', 'Hoja de Diagnóstico')
@section('page-title', 'Banco Técnico // Hoja de Trabajo')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 font-mono text-sm">
    <div class="noir-card bg-[#111318] p-6 border border-[#2d3038]">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 pb-4 border-b border-[#2d3038] mb-6">
            <div>
                <h2 class="text-base font-bold text-[#ffb800] uppercase">
                    ORDEN: {{ $orden->codigo_servicio }}
                </h2>
                <p class="text-[#8a8e9b]">DISPOSITIVO: {{ $orden->marca }} {{ $orden->modelo }} | S/N: {{ $orden->numero_serie }}</p>
            </div>
            <span class="px-3 py-1 bg-[#1d212b] border border-[#ffb800]/40 text-[#ffb800] font-bold rounded uppercase">
                ESTADO: {{ $orden->estado }}
            </span>
        </div>

        <div class="bg-[#16181f] p-4 rounded border border-[#2d3038] mb-6">
            <h3 class="text-[#8a8e9b] uppercase font-bold mb-1">Falla Reportada en Recepción:</h3>
            <p class="text-white">{{ $orden->falla_reportada }}</p>
        </div>

        <form action="{{ url('/banco-tecnico/cotizar/' . $orden->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- DIAGNÓSTICO TÉCNICO DETALLADO -->
            <div>
                <label class="block font-bold uppercase text-[#ffb800] mb-2">Diagnóstico Técnico Detallado</label>
                <textarea name="diagnostico_tecnico" rows="4" required placeholder="Ingresa pruebas realizadas, componentes dañados y solución propuesta..." class="w-full bg-[#16181f] border border-[#2d3038] rounded p-3 text-white focus:border-[#ffb800] focus:outline-none">{{ $orden->diagnostico ?? '' }}</textarea>
            </div>

            <!-- OBSERVACIONES TÉCNICOS + EVIDENCIAS FOTOGRÁFICAS -->
            <div class="space-y-3">
                <div>
                    <label class="block font-bold uppercase text-[#ffb800] mb-2">Observaciones Técnicos</label>
                    <textarea name="observaciones_taller" rows="3" placeholder="Ingresa observaciones físicas de cómo llegó el dispositivo al taller (ej. teclas faltantes, golpes, tornillos ausentes, detalles distintos al ingreso)..." class="w-full bg-[#16181f] border border-[#2d3038] rounded p-3 text-white focus:border-[#ffb800] focus:outline-none">{{ $orden->observaciones_taller ?? '' }}</textarea>
                </div>

                <div>
                    <label class="block font-bold uppercase text-[#8a8e9b] mb-2">Evidencias / Fotos del Técnico (Visible para el Cliente)</label>
                    <input type="file" name="fotos_diagnostico[]" id="fotos_diagnostico" multiple accept="image/*" onchange="previsualizarEvidencias(this)" class="w-full bg-[#16181f] border border-[#2d3038] rounded p-2.5 text-[#c4c6cf] file:mr-4 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-bold file:bg-[#588157] file:text-white hover:file:bg-[#a3b18a] hover:file:text-black cursor-pointer">
                    <div id="preview_evidencias" class="grid grid-cols-1 md:grid-cols-2 sm:grid-cols-4 gap-3 mt-3 hidden"></div>
                </div>
            </div>

            <!-- SELECTOR DE ALMACÉN & REFACCIONES (CON BUSCADOR) -->
            <div class="bg-[#16181f] p-4 rounded border border-[#2d3038] space-y-4">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 border-b border-[#2d3038] pb-2">
                    <h3 class="text-[#ffb800] font-bold uppercase">Solicitud de Refacciones a Almacén:</h3>
                    <button type="button" id="btn_add_refaccion" class="px-3 py-1 bg-[#ffb800]/20 text-[#ffb800] border border-[#ffb800]/40 font-bold rounded hover:bg-[#ffb800]/30 transition-colors">
                        + AGREGAR OTRA REFACCIÓN
                    </button>
                </div>

                <div id="contenedor_refacciones" class="space-y-3">
                    <div class="fila-refaccion grid grid-cols-1 sm:grid-cols-12 gap-3 items-start">
                        <div class="sm:col-span-8 relative">
                            <label class="block text-[#8a8e9b] mb-1 font-bold uppercase">Buscar y seleccionar refacción:</label>

                            <!-- Valores ocultos para el servidor y el cálculo total -->
                            <input type="hidden" name="items_id[]" class="input_item_id" value="">
                            <input type="hidden" class="input_item_precio" value="0">

                            <!-- Caja de búsqueda -->
                            <div class="flex gap-2">
                                <input type="text"
                                       autocomplete="off"
                                       placeholder="Escribe nombre o tipo (ej. pantalla, ssd, pasta)..."
                                       class="input_busqueda_r w-full bg-[#0d0f12] border border-[#2d3038] rounded p-2.5 text-white focus:border-[#ffb800] outline-none">
                                <button type="button"
                                        onclick="limpiarSeleccionRefaccion(this)"
                                        class="btn_limpiar_r hidden px-3 bg-[#1a1c23] text-[#ffb800] border border-[#2d3038] hover:border-[#ffb800] rounded text-xs font-bold uppercase whitespace-nowrap">
                                    CAMBIAR
                                </button>
                            </div>

                            <!-- Etiqueta de refacción seleccionada -->
                            <div class="seleccion_actual hidden mt-1.5 text-xs text-emerald-400 font-bold"></div>

                            <!-- Lista de coincidencias con botón SELECCIONAR -->
                            <div class="resultados_busqueda hidden absolute z-30 left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-[#0d0f12] border border-[#ffb800]/50 rounded shadow-xl divide-y divide-[#2d3038]">
                                @foreach($inventario ?? [] as $item)
                                    <div class="opcion_r p-2.5 flex items-center justify-between gap-2 hover:bg-[#16181f] transition-colors"
                                         data-id="{{ $item->id }}"
                                         data-nombre="{{ $item->nombre }}"
                                         data-tipo="{{ strtoupper($item->tipo) }}"
                                         data-stock="{{ $item->stock_actual }}"
                                         data-precio="{{ $item->precio_unitario }}"
                                         data-search="{{ strtolower($item->tipo . ' ' . $item->nombre) }}">
                                        <div class="min-w-0">
                                            <div class="text-white font-bold text-xs truncate">
                                                [{{ strtoupper($item->tipo) }}] {{ $item->nombre }}
                                            </div>
                                            <div class="text-[#8a8e9b] text-[11px]">
                                                Stock: <span class="text-emerald-400 font-bold">{{ $item->stock_actual }}</span>
                                                 | 
                                                Precio: <span class="text-[#ffb800] font-bold">${{ number_format($item->precio_unitario, 2) }} MXN</span>
                                            </div>
                                        </div>
                                        <button type="button"
                                                onclick="seleccionarRefaccion(this)"
                                                class="px-3 py-1 bg-[#ffb800] text-[#0d0f12] hover:bg-white font-bold text-[11px] uppercase rounded whitespace-nowrap transition-colors">
                                            SELECCIONAR
                                        </button>
                                    </div>
                                @endforeach
                                <div class="sin_coincidencias hidden p-3 text-center text-[#8a8e9b] text-xs uppercase">
                                    Sin coincidencias en el almacén.
                                </div>
                            </div>
                        </div>

                        <div class="sm:col-span-3">
                            <label class="block text-[#8a8e9b] mb-1 font-bold uppercase">Cantidad:</label>
                            <input type="number" name="cantidades_items[]" value="1" min="1" oninput="calcularTotal()" class="cant_item w-full bg-[#0d0f12] border border-[#2d3038] rounded p-2.5 text-white focus:border-[#ffb800]">
                        </div>

                        <div class="sm:col-span-1 text-right sm:pt-6">
                            <button type="button" onclick="eliminarFila(this)" class="btn_eliminar hidden w-full py-2.5 bg-red-500/20 text-red-400 border border-red-500/40 rounded hover:bg-red-500/30 font-bold">
                                ✕
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t border-[#2d3038] pt-6">
                <div>
                    <label class="block font-bold uppercase text-[#8a8e9b] mb-2">Costo Mano de Obra ($)</label>
                    <input type="number" step="0.01" name="costo_mano_obra" id="costo_mano_obra" required value="{{ $orden->costo_mano_obra ?? 500 }}" oninput="calcularTotal()" class="w-full bg-[#16181f] border border-[#2d3038] rounded p-3 text-white focus:border-[#ffb800] focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold uppercase text-[#8a8e9b] mb-2">Costo Refacciones / Insumos ($)</label>
                    <input type="number" step="0.01" name="costo_refacciones" id="costo_refacciones" readonly value="{{ $orden->costo_refacciones ?? 0 }}" class="w-full bg-[#0d0f12] border border-[#2d3038] rounded p-3 text-[#ffb800] font-bold focus:outline-none">
                </div>
            </div>

            <div class="bg-[#1d212b] p-4 rounded border border-[#ffb800]/20 space-y-2">
                <div class="flex justify-between text-white font-bold">
                    <span>COSTO TOTAL COTIZADO:</span>
                    <span id="txt_total" class="text-[#ffb800]">$0.00 MXN</span>
                </div>
                <div class="flex justify-between text-[#8a8e9b] text-sm">
                    <span>ANTICIPO MÍNIMO REQUERIDO (50%):</span>
                    <span id="txt_anticipo" class="text-emerald-400 font-bold">$0.00 MXN</span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 pt-4 border-t border-[#2d3038]">
                <a href="{{ route('banco.index') }}" class="text-[#8a8e9b] hover:text-white">← Volver al Banco</a>
                <button type="submit" class="px-6 py-3 bg-[#588157] text-white font-bold uppercase rounded hover:bg-[#a3b18a] hover:text-black transition-colors">
                    GENERAR COTIZACIÓN Y ENVIAR AL CLIENTE
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const normalizarTexto = (txt) => (txt || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

    function vincularBuscadorRefaccion(fila) {
        const input = fila.querySelector('.input_busqueda_r');
        const lista = fila.querySelector('.resultados_busqueda');
        const opciones = Array.from(fila.querySelectorAll('.opcion_r'));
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

    function seleccionarRefaccion(btn) {
        const opcion = btn.closest('.opcion_r');
        const fila = btn.closest('.fila-refaccion');

        fila.querySelector('.input_item_id').value = opcion.dataset.id;
        fila.querySelector('.input_item_precio').value = opcion.dataset.precio;

        const input = fila.querySelector('.input_busqueda_r');
        input.value = `[${opcion.dataset.tipo}] ${opcion.dataset.nombre}`;
        input.readOnly = true;

        const precioFormateado = parseFloat(opcion.dataset.precio || 0).toFixed(2);
        const tag = fila.querySelector('.seleccion_actual');
        tag.textContent = `SELECCIONADA: [${opcion.dataset.tipo}] ${opcion.dataset.nombre} (Stock: ${opcion.dataset.stock}) - $${precioFormateado} MXN`;
        tag.classList.remove('hidden');

        fila.querySelector('.btn_limpiar_r').classList.remove('hidden');
        fila.querySelector('.resultados_busqueda').classList.add('hidden');

        calcularTotal();
    }

    function limpiarSeleccionRefaccion(btn) {
        const fila = btn.closest('.fila-refaccion');
        fila.querySelector('.input_item_id').value = '';
        fila.querySelector('.input_item_precio').value = '0';

        const input = fila.querySelector('.input_busqueda_r');
        input.value = '';
        input.readOnly = false;
        input.focus();

        fila.querySelector('.seleccion_actual').classList.add('hidden');
        btn.classList.add('hidden');

        calcularTotal();
    }

    // Cerrar dropdown si el usuario hace clic fuera
    document.addEventListener('click', (e) => {
        document.querySelectorAll('.fila-refaccion').forEach(fila => {
            if (!fila.contains(e.target)) {
                fila.querySelector('.resultados_busqueda').classList.add('hidden');
            }
        });
    });

    function calcularTotal() {
        let totalRefacciones = 0;
        const filas = document.querySelectorAll('.fila-refaccion');

        filas.forEach(fila => {
            const itemId = fila.querySelector('.input_item_id').value;
            const precio = parseFloat(fila.querySelector('.input_item_precio').value || 0);
            const cantidad = parseInt(fila.querySelector('.cant_item').value || 0);

            if (itemId !== '') {
                totalRefacciones += (precio * cantidad);
            }
        });

        const manoObra = parseFloat(document.getElementById('costo_mano_obra').value || 0);
        const total = totalRefacciones + manoObra;
        const anticipo = total * 0.50;

        document.getElementById('costo_refacciones').value = totalRefacciones.toFixed(2);
        document.getElementById('txt_total').innerText = '$' + total.toFixed(2) + ' MXN';
        document.getElementById('txt_anticipo').innerText = '$' + anticipo.toFixed(2) + ' MXN';
    }

    document.getElementById('btn_add_refaccion').addEventListener('click', function () {
        const contenedor = document.getElementById('contenedor_refacciones');
        const primeraFila = contenedor.querySelector('.fila-refaccion');
        const nuevaFila = primeraFila.cloneNode(true);

        nuevaFila.querySelector('.input_item_id').value = '';
        nuevaFila.querySelector('.input_item_precio').value = '0';

        const input = nuevaFila.querySelector('.input_busqueda_r');
        input.value = '';
        input.readOnly = false;

        nuevaFila.querySelector('.seleccion_actual').classList.add('hidden');
        nuevaFila.querySelector('.btn_limpiar_r').classList.add('hidden');
        nuevaFila.querySelector('.resultados_busqueda').classList.add('hidden');
        nuevaFila.querySelector('.cant_item').value = 1;
        nuevaFila.querySelector('.btn_eliminar').classList.remove('hidden');

        contenedor.appendChild(nuevaFila);
        vincularBuscadorRefaccion(nuevaFila);
        calcularTotal();
    });

    function eliminarFila(btn) {
        const fila = btn.closest('.fila-refaccion');
        fila.remove();
        calcularTotal();
    }

    function previsualizarEvidencias(input) {
        const preview = document.getElementById('preview_evidencias');
        preview.innerHTML = '';

        if (input.files && input.files.length > 0) {
            preview.classList.remove('hidden');
            Array.from(input.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const div = document.createElement('div');
                    div.className = 'border border-[#2d3038] rounded overflow-hidden bg-[#0d0f12]';
                    div.innerHTML = `<img src="${e.target.result}" class="w-full h-24 object-cover">`;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        } else {
            preview.classList.add('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.fila-refaccion').forEach(vincularBuscadorRefaccion);
        calcularTotal();
    });
</script>
@endsection
