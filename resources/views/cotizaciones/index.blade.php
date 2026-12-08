@extends('layouts.private')

@section('title', 'Cotizaciones')
@section('page-title', 'Módulo de Cotizaciones & Presupuestos')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 font-mono text-sm">
    
    @if (session('success'))
        <div class="bg-emerald-950/80 border border-emerald-500/50 text-emerald-300 p-4 rounded flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-950/80 border border-red-500/50 text-red-300 p-4 rounded flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">warning</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="noir-card bg-[#111318] p-6 border border-[#2d3038]">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-[#2d3038]">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[#ffb800] text-2xl">request_quote</span>
                <div>
                    <h2 class="text-lg font-bold text-white uppercase tracking-wider">
                        Historial de Cotizaciones y Estados de Pago
                    </h2>
                    <p class="text-sm text-[#8a8e9b]">
                        Revisión de presupuestos de reparación, diagnóstico y decisiones del cliente.
                    </p>
                </div>
            </div>

            @php
    $uAuth = Auth::user();
    $rRaw = $uAuth->role ?? $uAuth->rol ?? null;
    $rNom = is_object($rRaw) ? ($rRaw->nombre ?? $rRaw->name ?? '') : (is_array($rRaw) ? ($rRaw['nombre'] ?? $rRaw['name'] ?? '') : (string) $rRaw);
    if ($rNom === '') {
        $mapRoles = [1 => 'administrador', 2 => 'recepcion', 3 => 'tecnico', 4 => 'almacen', 5 => 'cliente'];
        $rNom = $mapRoles[$uAuth->role_id ?? $uAuth->rol_id ?? 5] ?? '';
    }
    $esAdminVista = in_array(strtolower(trim($rNom)), ['admin', 'administrador', 'recepcion', 'recepcionista']);
@endphp
            @if($esAdminVista)
                <div class="w-full sm:w-80 relative flex items-center">
                    <svg class="w-4 h-4 text-[#a3b18a] absolute left-3 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z"/>
                    </svg>
                    <input type="text"
                        id="buscador-codigo-cotizaciones"
                        oninput="filtrarTablaPorCodigo('buscador-codigo-cotizaciones', 'tbody-cotizaciones', 'btn-limpiar-cotizaciones', 'vacio-cotizaciones')"
                        placeholder="Buscar por código (Ej: ST-2026-6255)..."
                        autocomplete="off"
                        class="w-full pl-9 pr-8 py-1.5 bg-[#181a20] border border-[#588157] text-white placeholder-[#8a8e9b] text-sm font-mono rounded focus:outline-none focus:border-[#a3b18a] transition-colors">
                    <button type="button"
                        id="btn-limpiar-cotizaciones"
                        onclick="limpiarFiltroCodigo('buscador-codigo-cotizaciones', 'tbody-cotizaciones', 'btn-limpiar-cotizaciones', 'vacio-cotizaciones')"
                        title="Limpiar búsqueda"
                        class="hidden absolute right-2.5 text-[#a3b18a] hover:text-white text-xs font-bold cursor-pointer">
                        ✕
                    </button>
                </div>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#2d3038] text-[#8a8e9b] uppercase">
                        <th class="p-3">Código</th>
                        <th class="p-3">Dispositivo</th>
                        <th class="p-3">Diagnóstico</th>
                        <th class="p-3">Total ($)</th>
                        <th class="p-3">Anticipo (50%)</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody id="tbody-cotizaciones" class="divide-y divide-[#2d3038] text-white">
                    @forelse ($cotizaciones as $cot)
                        <tr class="hover:bg-[#16181f]/50 transition-colors">
                            <td class="p-3 font-bold text-[#ffb800]">{{ $cot->codigo_servicio }}</td>
                            <td class="p-3">{{ $cot->marca }} {{ $cot->modelo }}</td>
                            <td class="p-3 max-w-xs truncate text-[#c4c6cf]">{{ $cot->diagnostico ?? 'En revisión' }}</td>
                            <td class="p-3 font-bold text-white">${{ number_format($cot->costo_total ?? 0, 2) }}</td>
                            <td class="p-3 text-emerald-400 font-bold">${{ number_format(($cot->costo_total ?? 0) * 0.5, 2) }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 bg-[#1d212b] border border-[#ffb800]/30 text-[#ffb800] rounded uppercase text-xs font-bold">
                                    {{ str_replace('_', ' ', $cot->estado) }}
                                </span>
                            </td>
                            <td class="p-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if(in_array(strtoupper($cot->estado), ['Terminado', 'TERMINADO', 'Cotizado', 'COTIZADO', 'En_Proceso', 'EN_PROCESO']))
                                        <a href="{{ route('cotizaciones.show', $cot->id) }}" 
                                           class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded transition-colors inline-block text-xs uppercase">
                                            ENTREGAR Y LIQUIDAR
                                        </a>
                                    @elseif(strtoupper($cot->estado) === 'ENTREGADO')
                                        <a href="{{ route('cotizaciones.show', $cot->id) }}" 
                                           class="px-2.5 py-1.5 bg-[#1d212b] text-[#8a8e9b] hover:text-white border border-[#2d3038] font-bold rounded transition-colors text-xs uppercase">
                                            VER DETALLE
                                        </a>
                                        <a href="{{ route('entrega.pdf', $cot->id) }}" 
                                           class="px-3 py-1.5 bg-[#ffb800] text-[#0d0f12] hover:bg-white font-bold rounded transition-colors inline-block text-xs uppercase">
                                            📄 PDF ENTREGA
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-[#8a8e9b]">
                                No se encontraron cotizaciones registradas en el sistema.
                            </td>
                        </tr>
                    @endforelse
                <tr id="vacio-cotizaciones" class="hidden"><td colspan="7" class="p-6 text-center text-[#8a8e9b] font-mono text-sm">No se encontró ninguna cotización con ese Código de Servicio.</td></tr>
</tbody>
            </table>
        </div>
    </div>
</div>
<script>
function filtrarTablaPorCodigo(inputId, tbodyId, btnId, emptyId) {
    const input = document.getElementById(inputId);
    const filtro = input ? input.value.trim().toUpperCase() : '';
    const btn = document.getElementById(btnId);
    if (btn) btn.classList.toggle('hidden', filtro.length === 0);

    const tbody = document.getElementById(tbodyId);
    if (!tbody) return;
    const filas = Array.from(tbody.querySelectorAll('tr')).filter(tr => tr.id !== emptyId && tr.querySelectorAll('td').length > 1);
    let visibles = 0;

    filas.forEach(function (fila) {
        const celdaCodigo = fila.querySelector('td:first-child');
        const codigo = celdaCodigo ? celdaCodigo.textContent.trim().toUpperCase() : '';
        if (filtro === '' || codigo.includes(filtro)) {
            fila.classList.remove('hidden');
            visibles++;
        } else {
            fila.classList.add('hidden');
        }
    });

    const filaVacia = document.getElementById(emptyId);
    if (filaVacia) filaVacia.classList.toggle('hidden', visibles > 0 || filas.length === 0);
}

function limpiarFiltroCodigo(inputId, tbodyId, btnId, emptyId) {
    const input = document.getElementById(inputId);
    if (input) {
        input.value = '';
        filtrarTablaPorCodigo(inputId, tbodyId, btnId, emptyId);
        input.focus();
    }
}
</script>
@endsection