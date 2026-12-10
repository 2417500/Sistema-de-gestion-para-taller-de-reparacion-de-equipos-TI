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
                                    @if(in_array(strtoupper($cot->estado), ['Terminado', 'TERMINADO']))
                                        <a href="{{ route('cotizaciones.show', $cot->id) }}" 
                                           class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded transition-colors inline-block text-xs uppercase">
                                            ENTREGAR Y LIQUIDAR
                                        </a>
@if(strtolower(trim((string)($orden->estado ?? ''))) === 'cancelado')
    <button type="button"
        onclick="abrirModalCancelacion(this)"
        data-codigo="{{ $orden->codigo_servicio }}"
        data-equipo="{{ trim(($orden->marca ?? '') . ' ' . ($orden->modelo ?? '')) }}"
        data-serie="{{ $orden->numero_serie ?? 'N/A' }}"
        data-cliente="{{ $orden->cliente_nombre ?? (Auth::user()->name ?? 'Cliente') }}"
        data-tecnico="{{ $orden->tecnico_nombre ?? 'Taller TecnoFix' }}"
        data-total="${{ number_format($orden->costo_total ?? 0, 2) }} MXN"
        data-fecha="{{ $orden->cancelado_at ?? $orden->updated_at ?? '' }}"
        data-falla="{{ $orden->falla_reportada ?? '' }}"
        data-motivo="{{ $orden->motivo_cancelacion ?? '' }}"
        class="px-3 py-1 bg-rose-700 border border-rose-500 text-white font-bold uppercase rounded hover:bg-rose-600 transition-colors text-xs shadow cursor-pointer inline-block">
        VER CANCELACIÓN
    </button>
@endif
                                    @elseif(strtoupper($cot->estado) === 'ENTREGADO')
                                        <a href="{{ route('cotizaciones.show', $cot->id) }}" 
                                           class="px-2.5 py-1.5 bg-[#1d212b] text-[#8a8e9b] hover:text-white border border-[#2d3038] font-bold rounded transition-colors text-xs uppercase">
                                            VER DETALLE
                                        </a>
@if(strtolower(trim((string)($orden->estado ?? ''))) === 'cancelado')
    <button type="button"
        onclick="abrirModalCancelacion(this)"
        data-codigo="{{ $orden->codigo_servicio }}"
        data-equipo="{{ trim(($orden->marca ?? '') . ' ' . ($orden->modelo ?? '')) }}"
        data-serie="{{ $orden->numero_serie ?? 'N/A' }}"
        data-cliente="{{ $orden->cliente_nombre ?? (Auth::user()->name ?? 'Cliente') }}"
        data-tecnico="{{ $orden->tecnico_nombre ?? 'Taller TecnoFix' }}"
        data-total="${{ number_format($orden->costo_total ?? 0, 2) }} MXN"
        data-fecha="{{ $orden->cancelado_at ?? $orden->updated_at ?? '' }}"
        data-falla="{{ $orden->falla_reportada ?? '' }}"
        data-motivo="{{ $orden->motivo_cancelacion ?? '' }}"
        class="px-3 py-1 bg-rose-700 border border-rose-500 text-white font-bold uppercase rounded hover:bg-rose-600 transition-colors text-xs shadow cursor-pointer inline-block">
        VER CANCELACIÓN
    </button>
@endif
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
<!-- SOPORTEC_MODAL_CANCELACION_START -->
<div id="modal-cancelacion" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.82); z-index:99999; align-items:center; justify-content:center; padding:16px; backdrop-filter:blur(3px);">
    <div style="background:#18261f; border:2px solid #f43f5e; border-radius:10px; max-width:580px; width:100%; padding:24px; color:#f1f5f9; box-shadow:0 20px 50px rgba(0,0,0,0.75); font-family:sans-serif;">
        <div style="display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid rgba(244,63,94,0.4); padding-bottom:12px; margin-bottom:16px;">
            <div style="display:flex; align-items:center; gap:10px;">
                <span style="padding:3px 10px; background:#e11d48; color:#fff; font-size:11px; font-weight:800; border-radius:4px; letter-spacing:0.05em;">ORDEN CANCELADA</span>
                <h3 id="mc-codigo" style="margin:0; font-size:16px; font-weight:800; font-family:monospace; color:#fda4af;"></h3>
            </div>
            <button type="button" onclick="cerrarModalCancelacion()" style="background:transparent; border:none; color:#94a3b8; font-size:20px; font-weight:bold; cursor:pointer; padding:0 6px;">✕</button>
        </div>

        <div style="display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:12px; font-size:12px; background:#111c16; padding:14px; border-radius:6px; border:1px solid rgba(88,129,87,0.45); margin-bottom:14px;">
            <div><span style="color:#a3b18a; display:block; font-size:10px; text-transform:uppercase;">Cliente:</span><strong id="mc-cliente" style="color:#fff;"></strong></div>
            <div><span style="color:#a3b18a; display:block; font-size:10px; text-transform:uppercase;">Técnico Asignado:</span><strong id="mc-tecnico" style="color:#fff;"></strong></div>
            <div><span style="color:#a3b18a; display:block; font-size:10px; text-transform:uppercase;">Equipo / Modelo:</span><strong id="mc-equipo" style="color:#fff;"></strong></div>
            <div><span style="color:#a3b18a; display:block; font-size:10px; text-transform:uppercase;">N° de Serie:</span><strong id="mc-serie" style="font-family:monospace; color:#fff;"></strong></div>
            <div><span style="color:#a3b18a; display:block; font-size:10px; text-transform:uppercase;">Cotización Total:</span><strong id="mc-total" style="font-family:monospace; color:#fcd34d;"></strong></div>
            <div><span style="color:#a3b18a; display:block; font-size:10px; text-transform:uppercase;">Fecha Cancelación:</span><strong id="mc-fecha" style="font-family:monospace; color:#cbd5e1;"></strong></div>
        </div>

        <div style="margin-bottom:14px;">
            <span style="font-size:11px; font-weight:800; text-transform:uppercase; color:#fb7185; display:block; margin-bottom:6px;">MOTIVO / DESCRIPCIÓN DE LA CANCELACIÓN:</span>
            <div id="mc-motivo" style="padding:12px; border-radius:6px; background:rgba(136,19,55,0.35); border:1px solid rgba(244,63,94,0.55); color:#ffe4e6; font-size:12px; white-space:pre-line; line-height:1.45;"></div>
        </div>

        <div style="margin-bottom:18px;">
            <span style="font-size:11px; font-weight:800; text-transform:uppercase; color:#a3b18a; display:block; margin-bottom:6px;">HISTORIAL / FALLA REPORTADA DE LA ORDEN:</span>
            <div id="mc-falla" style="padding:10px 12px; border-radius:6px; background:#111c16; border:1px solid rgba(88,129,87,0.45); color:#cbd5e1; font-size:12px; white-space:pre-line; max-height:130px; overflow-y:auto;"></div>
        </div>

        <div style="display:flex; justify-content:flex-end; border-top:1px solid rgba(88,129,87,0.3); padding-top:12px;">
            <button type="button" onclick="cerrarModalCancelacion()" style="padding:8px 18px; background:#be123c; border:none; color:#fff; font-size:12px; font-weight:800; text-transform:uppercase; border-radius:5px; cursor:pointer;">
                CERRAR DETALLE
            </button>
        </div>
    </div>
</div>
<script>
window.abrirModalCancelacion = function(btn) {
    const d = btn.dataset || {};
    document.getElementById('mc-codigo').textContent = d.codigo || '';
    document.getElementById('mc-cliente').textContent = d.cliente || 'Cliente';
    document.getElementById('mc-tecnico').textContent = d.tecnico || 'Sin asignar';
    document.getElementById('mc-equipo').textContent = d.equipo || 'N/A';
    document.getElementById('mc-serie').textContent = d.serie || 'N/A';
    document.getElementById('mc-total').textContent = d.total || '$0.00 MXN';
    document.getElementById('mc-fecha').textContent = d.fecha || 'Registrada';

    let motivo = (d.motivo || '').trim();
    const falla = (d.falla || '').trim();
    if (!motivo && falla.includes('[Respuesta Cliente')) {
        const parts = falla.split('[Respuesta Cliente');
        motivo = '[Respuesta Cliente' + parts[parts.length - 1];
    }
    document.getElementById('mc-motivo').textContent = motivo || 'El cliente canceló la cotización sin observaciones adicionales.';
    document.getElementById('mc-falla').textContent = falla || 'Sin detalles adicionales.';

    const modal = document.getElementById('modal-cancelacion');
    modal.style.display = 'flex';
};

window.cerrarModalCancelacion = function() {
    const modal = document.getElementById('modal-cancelacion');
    if (modal) modal.style.display = 'none';
};

document.addEventListener('click', function(e) {
    const modal = document.getElementById('modal-cancelacion');
    if (modal && e.target === modal) {
        cerrarModalCancelacion();
    }
});
</script>
<!-- SOPORTEC_MODAL_CANCELACION_END -->