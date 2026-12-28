@extends('layouts.private')

@section('title', 'Gestión de Almacén')
@section('page-title', 'Control de Stock & Inventario')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 font-mono text-sm">

    @if (session('success'))
        <div class="bg-emerald-950/80 border border-emerald-500/50 text-emerald-300 p-4 rounded flex items-center gap-2">
            <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-rose-950/80 border border-rose-500/50 text-rose-300 p-4 rounded flex items-center gap-2">
            <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- CABECERA & BOTÓN PARA REGISTRAR NUEVO ÍTEM -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-2 border-b border-[#2d3038]">
        <div>
            <h2 class="text-sm font-bold text-white uppercase tracking-wider">PANEL DE ALMACÉN & INVENTARIO MULTI-CATÁLOGO</h2>
            <p class="text-[#8a8e9b] text-[13px]">Control preventivo de stock por umbral mínimo individual para herramientas y refacciones.</p>
        </div>
        
        <button type="button" onclick="document.getElementById('modal-nuevo-item').classList.remove('hidden')" 
            class="px-4 py-2 bg-[#588157] text-white font-extrabold uppercase rounded hover:bg-[#a3b18a] hover:text-[#1d2e26] transition-colors flex items-center gap-2 shadow-lg">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/></svg>
            <span>REGISTRAR NUEVO ÍTEM</span>
        </button>
    </div>

    <!-- 1. ALMACÉN DE REFACCIONES -->
    <div class="noir-card bg-[#111318] border border-[#2d3038] p-6 space-y-4 rounded">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pb-3 border-b border-[#2d3038]">
            <div class="flex flex-col gap-1.5 min-w-[160px]">
                <svg class="w-5 h-5 fill-current text-[#a3b18a]" viewBox="0 0 24 24"><path d="M15 9H9v6h6V9zm-2 4h-2v-2h2v2zm8-2V9h-2V7c0-1.1-.9-2-2-2h-2V3h-2v2h-2V3H9v2H7c-1.1 0-2 .9-2 2v2H3v2h2v2H3v2h2v2c0 1.1.9 2 2 2h2v2h2v-2h2v2h2v-2h2c1.1 0 2-.9 2-2v-2h2v-2h-2v-2h2zm-4 6H7V7h10v10z"/></svg>
                <h3 class="text-sm font-bold text-white uppercase tracking-wider">ALMACÉN DE REFACCIONES</h3>
            </div>
            <span class="text-sm text-[#8a8e9b] font-bold">TOTAL: {{ count($refacciones) }} ÍTEMS</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-white border-collapse">
                <thead>
                    <tr class="border-b border-[#2d3038] text-[#8a8e9b] uppercase text-xs">
                        <th class="p-2">ÍTEM / REFACCIÓN</th>
                        <th class="p-2 text-center">VALOR / PRECIO UNITARIO</th>
                        <th class="p-2 text-center">STOCK ACTUAL</th>
                        <th class="p-2 text-center">ESTADO DEL STOCK</th>
                        <th class="p-2 text-right">REABASTECER STOCK</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#2d3038]/50">
                    @forelse ($refacciones as $item)
                        @php
                            $minimo = max(1, intval($item->stock_minimo ?? 2));
                            $enRiesgo = intval($item->stock_actual) <= $minimo;
                        @endphp
                        <tr class="hover:bg-[#181a20] transition-colors">
                            <td class="p-2 font-bold">{{ $item->nombre }}</td>
                            <td class="p-2 text-center text-[#a3b18a] font-bold">${{ number_format($item->precio_unitario, 2) }}</td>
                            <td class="p-2 text-center">
                                <div class="inline-flex items-center justify-center gap-2">
                                    <span class="px-2 py-0.5 {{ $enRiesgo ? 'bg-rose-950/80 border border-rose-500/50 text-rose-300 font-extrabold' : 'bg-emerald-950/80 border border-emerald-500/50 text-emerald-400 font-bold' }} rounded text-xs">
                                        {{ $item->stock_actual }} pzs
                                    </span>

                                    <button type="button"
                                        data-id="{{ $item->id }}"
                                        data-nombre="{{ $item->nombre }}"
                                        data-precio="{{ $item->precio_unitario }}"
                                        data-minimo="{{ $minimo }}"
                                        data-tipo="refaccion"
                                        onclick="abrirModalEditar(this)"
                                        class="px-2 py-0.5 bg-[#588157]/30 hover:bg-[#588157] border border-[#588157] text-white font-bold rounded uppercase text-xs transition-colors inline-flex items-center gap-1"
                                        title="Editar nombre, precio y stock mínimo de alerta">
                                        <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                        <span>EDITAR</span>
                                    </button>
                                </div>
                            </td>
                            <td class="p-2 text-center">
                                @if($enRiesgo)
                                    <span class="px-2.5 py-0.5 bg-rose-600 text-white font-extrabold rounded uppercase text-xs inline-flex items-center gap-1 shadow">
                                        EN RIESGO (Mín: {{ $minimo }})
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 bg-emerald-950/80 border border-emerald-500/50 text-emerald-400 font-bold rounded uppercase text-xs">
                                        NORMAL (Mín: {{ $minimo }})
                                    </span>
                                @endif
                            </td>
                            <td class="p-2 text-right">
                                <form action="{{ route('almacen.reabastecer', $item->id) }}" method="POST" class="inline-flex items-center gap-2">
                                    @csrf
                                    <input type="number" name="cantidad" min="1" value="5" required 
                                        class="w-16 bg-[#181a20] border border-[#2d3038] text-white p-1 text-center rounded focus:border-[#588157] focus:outline-none">
                                    <button type="submit" style="color: #ffffff;" class="px-3 py-1 bg-[#588157] hover:bg-[#466845] !text-white font-bold rounded uppercase text-xs transition-colors inline-flex items-center gap-1 shadow-sm">
                                        <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                                        <span>SUMAR</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-[#8a8e9b]">No hay refacciones registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. ALMACÉN DE HERRAMIENTAS -->
    <div class="noir-card bg-[#111318] border border-[#2d3038] p-6 space-y-4 rounded">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pb-3 border-b border-[#2d3038]">
            <div class="flex flex-col gap-1.5 min-w-[160px]">
                <svg class="w-5 h-5 fill-current text-[#a3b18a]" viewBox="0 0 24 24"><path d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.4-2.4c.4-.4.4-1 0-1.3z"/></svg>
                <h3 class="text-sm font-bold text-white uppercase tracking-wider">ALMACÉN DE HERRAMIENTAS DE TALLER</h3>
            </div>
            <span class="text-sm text-[#8a8e9b] font-bold">TOTAL: {{ count($herramientas) }} ÍTEMS</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-white border-collapse">
                <thead>
                    <tr class="border-b border-[#2d3038] text-[#8a8e9b] uppercase text-xs">
                        <th class="p-2">HERRAMIENTA</th>
                        <th class="p-2 text-center">DISPONIBLE EN STOCK</th>
                        <th class="p-2 text-center">ESTADO DEL STOCK</th>
                        <th class="p-2 text-right">REABASTECER STOCK</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#2d3038]/50">
                    @forelse ($herramientas as $item)
                        @php
                            $minimoH = max(1, intval($item->stock_minimo ?? 2));
                            $enRiesgoH = intval($item->stock_actual) <= $minimoH;
                        @endphp
                        <tr class="hover:bg-[#181a20] transition-colors">
                            <td class="p-2 font-bold">{{ $item->nombre }}</td>
                            <td class="p-2 text-center">
                                <div class="inline-flex items-center justify-center gap-2">
                                    <span class="px-2 py-0.5 {{ $enRiesgoH ? 'bg-rose-950/80 border border-rose-500/50 text-rose-300 font-extrabold' : 'bg-emerald-950/80 border border-emerald-500/50 text-emerald-400 font-bold' }} rounded text-xs">
                                        {{ $item->stock_actual }} disponibles
                                    </span>

                                    <button type="button"
                                        data-id="{{ $item->id }}"
                                        data-nombre="{{ $item->nombre }}"
                                        data-precio="0"
                                        data-minimo="{{ $minimoH }}"
                                        data-tipo="herramienta"
                                        onclick="abrirModalEditar(this)"
                                        class="px-2 py-0.5 bg-[#588157]/30 hover:bg-[#588157] border border-[#588157] text-white font-bold rounded uppercase text-xs transition-colors inline-flex items-center gap-1"
                                        title="Editar nombre y stock mínimo de herramienta">
                                        <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                        <span>EDITAR</span>
                                    </button>
                                </div>
                            </td>
                            <td class="p-2 text-center">
                                @if($enRiesgoH)
                                    <span class="px-2.5 py-0.5 bg-rose-600 text-white font-extrabold rounded uppercase text-xs inline-flex items-center gap-1 shadow">
                                        EN RIESGO (Mín: {{ $minimoH }})
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 bg-emerald-950/80 border border-emerald-500/50 text-emerald-400 font-bold rounded uppercase text-xs">
                                        NORMAL (Mín: {{ $minimoH }})
                                    </span>
                                @endif
                            </td>
                            <td class="p-2 text-right">
                                <form action="{{ route('almacen.reabastecer', $item->id) }}" method="POST" class="inline-flex items-center gap-2">
                                    @csrf
                                    <input type="number" name="cantidad" min="1" value="1" required 
                                        class="w-16 bg-[#181a20] border border-[#2d3038] text-white p-1 text-center rounded focus:border-[#588157] focus:outline-none">
                                    <button type="submit" style="color: #ffffff;" class="px-3 py-1 bg-[#588157] hover:bg-[#466845] !text-white font-bold rounded uppercase text-xs transition-colors inline-flex items-center gap-1 shadow-sm">
                                        <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                                        <span>SUMAR</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-4 text-center text-[#8a8e9b]">No hay herramientas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 3. DESPACHO DE HERRAMIENTAS Y SOLICITUDES PENDIENTES -->
    @if(count($herramientasParaEnviar) > 0 || count($solicitudesAutorizadas) > 0)
        <div class="noir-card bg-[#111318] border border-[#2d3038] p-6 space-y-4 rounded">
            <div class="flex items-center gap-2 pb-3 border-b border-[#2d3038]">
                <svg class="w-5 h-5 fill-current text-[#a3b18a]" viewBox="0 0 24 24"><path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4zM6 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm13.5-9l1.96 2.5H17V9.5h2.5zm-1.5 9c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg>
                <h3 class="text-sm font-bold text-white uppercase tracking-wider">ENTREGAS Y DESPACHOS PENDIENTES</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <h4 class="text-[#a3b18a] font-bold uppercase text-[13px] mb-2">Herramientas Autorizadas por Admin:</h4>
                    <div class="space-y-2">
                        @forelse($herramientasParaEnviar as $h)
                            <div class="bg-[#181a20] border border-[#2d3038] p-3 rounded flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-white">
                                <div>
                                    <p class="font-bold">{{ $h->herramienta_nombre }} ({{ $h->cantidad }} pzs)</p>
                                    <p class="text-sm text-[#8a8e9b]">Técnico: {{ $h->tecnico_nombre }}</p>
                                </div>
                                <form action="{{ route('almacen.herramientas.enviar', $h->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-[#588157] text-white font-extrabold rounded hover:bg-[#a3b18a] hover:text-[#1d2e26] uppercase text-xs transition-colors">
                                        DESPACHAR
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-[#8a8e9b] text-[13px]">No hay herramientas pendientes de salida.</p>
                        @endforelse
                    </div>
                </div>

                <div>
                    <h4 class="text-[#a3b18a] font-bold uppercase text-[13px] mb-2">Refacciones Solicitadas por Técnico:</h4>
                    <div class="space-y-2">
                        @forelse($solicitudesAutorizadas as $s)
                            <div class="bg-[#181a20] border border-[#2d3038] p-3 rounded flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-white">
                                <div>
                                    <p class="font-bold">{{ $s->item_nombre }} ({{ $s->cantidad }} pzs)</p>
                                    <p class="text-sm text-[#8a8e9b]">Orden: {{ $s->codigo_servicio }} | Técnico: {{ $s->tecnico_nombre }}</p>
                                </div>
                                <form action="{{ route('almacen.despachar', $s->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-emerald-600 text-white font-extrabold rounded hover:bg-emerald-500 uppercase text-xs transition-colors">
                                        ENTREGAR REFACCIÓN
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-[#8a8e9b] text-[13px]">No hay solicitudes de refacciones pendientes.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>

<!-- MODAL REGISTRO DE NUEVO ÍTEM EN ALMACÉN -->
<div id="modal-nuevo-item" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4 z-50">
    <div class="noir-card bg-[#111318] border border-[#2d3038] p-6 max-w-md w-full space-y-4 font-mono text-sm rounded text-white shadow-2xl">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pb-3 border-b border-[#2d3038]">
            <div class="flex flex-col gap-1.5 min-w-[160px]">
                <svg class="w-5 h-5 fill-current text-[#a3b18a]" viewBox="0 0 24 24"><path d="M19 3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/></svg>
                <h3 class="text-sm font-bold uppercase tracking-wider">REGISTRAR EN CATÁLOGOS DE ALMACÉN</h3>
            </div>
            <button type="button" onclick="document.getElementById('modal-nuevo-item').classList.add('hidden')" class="text-[#8a8e9b] hover:text-white">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
            </button>
        </div>

        <form action="{{ route('almacen.nuevoItem') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Tipo de Almacén / Categoría *</label>
                <select name="tipo" id="modal_tipo_item" required onchange="togglePrecioField(this.value)"
                    class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">
                    <option value="refaccion">ALMACÉN DE REFACCIONES</option>
                    <option value="herramienta">ALMACÉN DE HERRAMIENTAS</option>
                </select>
            </div>

            <div>
                <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Nombre del Producto / Herramienta *</label>
                <input type="text" name="nombre" required placeholder="Ej: Tornillos M2.5, Pantalla LED 15.6..." 
                    class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Stock Inicial *</label>
                    <input type="number" name="stock_actual" min="1" value="10" required 
                        class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Stock Mínimo de Alerta *</label>
                    <input type="number" name="stock_minimo" min="1" value="3" required 
                        class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">
                </div>
            </div>

            <div id="wrapper_precio_unitario">
                <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Costo / Valor Unitario ($) *</label>
                <input type="number" step="0.01" name="precio_unitario" id="modal_precio_unitario" value="0.00" placeholder="0.00"
                    class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-[#2d3038]">
                <button type="button" onclick="document.getElementById('modal-nuevo-item').classList.add('hidden')" 
                    class="px-4 py-2 bg-[#181a20] border border-[#2d3038] text-white rounded hover:bg-[#252830]">
                    CANCELAR
                </button>
                <button type="submit" class="px-5 py-2 bg-[#588157] text-white font-extrabold uppercase rounded hover:bg-[#a3b18a] hover:text-[#1d2e26] transition-colors">
                    GUARDAR EN ALMACÉN
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDICIÓN DE ÍTEM EN ALMACÉN -->
<div id="modal-editar-item" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4 z-50">
    <div class="noir-card bg-[#111318] border border-[#2d3038] p-6 max-w-md w-full space-y-4 font-mono text-sm rounded text-white shadow-2xl">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pb-3 border-b border-[#2d3038]">
            <div class="flex flex-col gap-1.5 min-w-[160px]">
                <svg class="w-5 h-5 fill-current text-[#a3b18a]" viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                <h3 id="titulo_modal_editar" class="text-sm font-bold uppercase tracking-wider">EDITAR ÍTEM DE ALMACÉN</h3>
            </div>
            <button type="button" onclick="document.getElementById('modal-editar-item').classList.add('hidden')" class="text-[#8a8e9b] hover:text-white">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
            </button>
        </div>

        <form id="form-editar-item" action="" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="tipo" id="edit_tipo_item">

            <div>
                <label id="label_edit_nombre" class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Nombre *</label>
                <input type="text" name="nombre" id="edit_nombre_item" required
                    class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">
            </div>

            <div>
                <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Stock Mínimo de Alerta (Preventivo) *</label>
                <input type="number" min="1" name="stock_minimo" id="edit_minimo_item" required
                    class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">
                <span class="text-sm text-[#8a8e9b] block mt-1">Si el stock actual es igual o menor a este valor, aparecerá EN RIESGO en todos los menús.</span>
            </div>

            <div id="wrapper_edit_precio">
                <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Valor / Precio Unitario ($) *</label>
                <input type="number" step="0.01" min="0" name="precio_unitario" id="edit_precio_item"
                    class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-[#2d3038]">
                <button type="button" onclick="document.getElementById('modal-editar-item').classList.add('hidden')" 
                    class="px-4 py-2 bg-[#181a20] border border-[#2d3038] text-white rounded hover:bg-[#252830]">
                    CANCELAR
                </button>
                <button type="submit" class="px-5 py-2 bg-[#588157] text-white font-extrabold uppercase rounded hover:bg-[#a3b18a] hover:text-[#1d2e26] transition-colors">
                    GUARDAR CAMBIOS
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function togglePrecioField(tipo) {
    const wrapper = document.getElementById('wrapper_precio_unitario');
    const inputPrecio = document.getElementById('modal_precio_unitario');
    
    if (tipo === 'herramienta') {
        wrapper.classList.add('hidden');
        inputPrecio.value = "0.00";
    } else {
        wrapper.classList.remove('hidden');
    }
}

function abrirModalEditar(btn) {
    const id = btn.getAttribute('data-id');
    const nombre = btn.getAttribute('data-nombre');
    const precio = btn.getAttribute('data-precio');
    const minimo = btn.getAttribute('data-minimo') || 2;
    const tipo = btn.getAttribute('data-tipo');

    const form = document.getElementById('form-editar-item');
    form.action = "{{ url('/almacen/item') }}/" + id;

    document.getElementById('edit_tipo_item').value = tipo;
    document.getElementById('edit_nombre_item').value = nombre;
    document.getElementById('edit_minimo_item').value = minimo;

    const wrapperPrecio = document.getElementById('wrapper_edit_precio');
    const inputPrecio = document.getElementById('edit_precio_item');
    const titulo = document.getElementById('titulo_modal_editar');
    const labelNombre = document.getElementById('label_edit_nombre');

    if (tipo === 'herramienta') {
        titulo.textContent = 'EDITAR HERRAMIENTA Y STOCK MÍNIMO';
        labelNombre.textContent = 'Nombre de la Herramienta *';
        wrapperPrecio.classList.add('hidden');
        inputPrecio.required = false;
        inputPrecio.value = '0.00';
    } else {
        titulo.textContent = 'EDITAR REFACCIÓN, VALOR Y STOCK MÍNIMO';
        labelNombre.textContent = 'Ítem / Refacción *';
        wrapperPrecio.classList.remove('hidden');
        inputPrecio.required = true;
        inputPrecio.value = parseFloat(precio).toFixed(2);
    }

    document.getElementById('modal-editar-item').classList.remove('hidden');
}
</script>

<!-- HERRAMIENTAS VACÍAS / DAÑADAS PENDIENTES DE BAJA -->
<div class="mt-8 bg-[#111318] border border-amber-500/40 rounded p-6 shadow-xl">
    <div class="flex items-center justify-between border-b border-[#2d3038] pb-3 mb-4">
        <h3 class="text-amber-400 font-bold text-sm uppercase tracking-wider">
            HERRAMIENTAS VACÍAS / DAÑADAS PENDIENTES DE BAJA
        </h3>
        <span class="text-xs font-mono text-[#8a8e9b]">
            PENDIENTES: {{ isset($herramientasVacias) ? $herramientasVacias->count() : 0 }}
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#2d3038] text-[#8a8e9b] text-xs uppercase font-mono">
                    <th class="py-2 px-3">Herramienta</th>
                    <th class="py-2 px-3">Núm. Serie</th>
                    <th class="py-2 px-3">Reportada Por</th>
                    <th class="py-2 px-3">Observaciones</th>
                    <th class="py-2 px-3">Acción / Baja</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#2d3038] text-sm">
                @forelse($herramientasVacias ?? [] as $hv)
                    <tr class="hover:bg-[#181a20] transition-colors">
                        <td class="py-3 px-3 text-white font-bold">
                            {{ $hv->nombre }}
                            <span class="block text-xs text-[#8a8e9b] font-normal">
                                {{ $hv->marca }} {{ $hv->modelo }}
                            </span>
                        </td>
                        <td class="py-3 px-3">
                            <span class="px-2 py-0.5 text-xs font-bold font-mono bg-amber-500/15 text-amber-400 border border-amber-500/40 rounded whitespace-nowrap">
                                {{ $hv->numero_serie }}
                            </span>
                        </td>
                        <td class="py-3 px-3 text-white font-semibold">
                            {{ $hv->tecnico_reporte }}
                            <span class="block text-[10px] text-[#8a8e9b] font-mono">
                                {{ $hv->fecha_reporte }}
                            </span>
                        </td>
                        <td class="py-3 px-3 text-[#d1d5db] text-xs">
                            {{ $hv->observaciones_reporte }}
                        </td>
                        <td class="py-3 px-3">
                            <form action="{{ route('almacen.herramientas.baja', $hv->id) }}" method="POST" class="flex flex-col gap-1.5 min-w-[160px]">
                                @csrf
                                <input type="text" name="motivo_baja" required maxlength="255"
                                       placeholder="Motivo de la baja..."
                                       class="w-full bg-[#0d0f12] border border-[#2d3038] rounded px-2 py-1 text-white text-xs focus:border-rose-500 outline-none">
                                <button type="submit"
                                        class="px-3 py-1 bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold uppercase rounded whitespace-nowrap transition-colors">
                                    DAR DE BAJA
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-[#8a8e9b] text-xs uppercase">
                            No hay herramientas vacías o dañadas pendientes de baja.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- HISTORIAL DE HERRAMIENTAS DADAS DE BAJA -->
<div class="mt-8 bg-[#111318] border border-[#2d3038] rounded p-6 shadow-xl">
    <div class="flex items-center justify-between border-b border-[#2d3038] pb-3 mb-4">
        <h3 class="text-white font-bold text-sm uppercase tracking-wider">
            HISTORIAL DE HERRAMIENTAS DADAS DE BAJA
        </h3>
        <span class="text-xs font-mono text-[#8a8e9b]">
            TOTAL: {{ isset($historialBajas) ? $historialBajas->count() : 0 }} REGISTROS
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#2d3038] text-[#8a8e9b] text-xs uppercase font-mono">
                    <th class="py-2 px-3">Herramienta</th>
                    <th class="py-2 px-3">Núm. Serie</th>
                    <th class="py-2 px-3">Motivo de Baja</th>
                    <th class="py-2 px-3">Autorizada Por</th>
                    <th class="py-2 px-3">Fecha de Baja</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#2d3038] text-sm">
                @forelse($historialBajas ?? [] as $baja)
                    <tr class="hover:bg-[#181a20] transition-colors">
                        <td class="py-3 px-3 text-white font-bold">
                            {{ $baja->nombre }}
                            <span class="block text-xs text-[#8a8e9b] font-normal">
                                {{ $baja->marca }} {{ $baja->modelo }}
                            </span>
                        </td>
                        <td class="py-3 px-3">
                            <span class="px-2 py-0.5 text-xs font-bold font-mono bg-rose-500/15 text-rose-400 border border-rose-500/40 rounded">
                                {{ $baja->numero_serie }}
                            </span>
                        </td>
                        <td class="py-3 px-3 text-[#d1d5db]">
                            {{ $baja->motivo_baja ?? 'Sin motivo registrado' }}
                        </td>
                        <td class="py-3 px-3 text-[#8a8e9b]">
                            {{ $baja->baja_por_nombre ?? 'Sistema' }}
                        </td>
                        <td class="py-3 px-3 text-[#8a8e9b] font-mono text-xs">
                            {{ $baja->fecha_baja ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-[#8a8e9b] text-xs uppercase">
                            No hay herramientas dadas de baja registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- HISTORIAL DE DEVOLUCIONES DE HERRAMIENTAS -->
<div class="mt-8 bg-[#111318] border border-[#2d3038] rounded p-6 shadow-xl">
    <div class="flex items-center justify-between border-b border-[#2d3038] pb-3 mb-4">
        <h3 class="text-white font-bold text-sm uppercase tracking-wider">
            HISTORIAL DE DEVOLUCIONES (TÉCNICOS)
        </h3>
        <span class="text-xs font-mono text-[#8a8e9b]">
            ÚLTIMOS {{ isset($historialDevoluciones) ? $historialDevoluciones->count() : 0 }} REGISTROS
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#2d3038] text-[#8a8e9b] text-xs uppercase font-mono">
                    <th class="py-2 px-3">Herramienta</th>
                    <th class="py-2 px-3">Núm. Serie</th>
                    <th class="py-2 px-3">Técnico</th>
                    <th class="py-2 px-3">Estado Reportado</th>
                    <th class="py-2 px-3">Observaciones</th>
                    <th class="py-2 px-3">Fecha Devolución</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#2d3038] text-sm">
                @forelse($historialDevoluciones ?? [] as $dev)
                    @php
                        $est = strtolower($dev->estado_devolucion ?? 'sin_reportar');
                        $badgeClase = match($est) {
                            'bien' => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/40',
                            'medio' => 'bg-amber-500/15 text-amber-400 border-amber-500/40',
                            'vacio', 'agotado', 'dañado' => 'bg-rose-500/15 text-rose-400 border-rose-500/40',
                            default => 'bg-slate-500/15 text-slate-400 border-slate-500/40',
                        };
                    @endphp
                    <tr class="hover:bg-[#181a20] transition-colors">
                        <td class="py-3 px-3 text-white font-bold">
                            {{ $dev->herramienta_nombre }}
                        </td>
                        <td class="py-3 px-3">
                            @if(!empty($dev->numero_serie_asignado))
                                <span class="px-2 py-0.5 text-xs font-bold font-mono bg-[#181a20] text-[#a3b18a] border border-[#588157]/40 rounded whitespace-nowrap">
                                    {{ $dev->numero_serie_asignado }}
                                </span>
                            @else
                                <span class="text-xs text-[#8a8e9b] font-mono">N/A</span>
                            @endif
                        </td>
                        <td class="py-3 px-3 text-white">
                            {{ $dev->tecnico_nombre }}
                        </td>
                        <td class="py-3 px-3">
                            <span class="px-2 py-0.5 text-xs font-bold uppercase border rounded whitespace-nowrap {{ $badgeClase }}">
                                {{ strtoupper(str_replace('_', ' ', $est)) }}
                            </span>
                        </td>
                        <td class="py-3 px-3 text-[#d1d5db] text-xs">
                            {{ $dev->observaciones_devolucion ?: 'Sin observaciones' }}
                        </td>
                        <td class="py-3 px-3 text-[#8a8e9b] font-mono text-xs whitespace-nowrap">
                            {{ $dev->updated_at }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-[#8a8e9b] text-xs uppercase">
                            Aún no hay devoluciones registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection