<x-app-layout>
    <div class="flex min-h-screen">
        <!-- BARRA LATERAL PORTAL CLIENTE -->
        <div id="client-sidebar-backdrop" onclick="toggleClientSidebar()" class="fixed inset-0 bg-black/70 z-40 hidden md:hidden"></div>
        <aside id="client-sidebar" class="admin-sidebar w-64 border-r flex flex-col justify-between p-4 flex-shrink-0 fixed inset-y-0 left-0 z-50 transform -translate-x-full transition-transform duration-300 ease-in-out md:sticky md:top-0 md:translate-x-0 h-screen overflow-y-auto">
            <div class="space-y-6">
                <!-- LOGO / ENCABEZADO SISTEMA -->
                <div class="flex items-center justify-between gap-2 pb-4 border-b border-[#588157]">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-[#588157] text-white font-bold flex items-center justify-center rounded text-sm shadow">
                            SF
                        </div>
                        <div>
                            <h1 class="text-sm font-bold uppercase leading-none font-titulos dynamic-title">TECNOFIX</h1>
                            <span class="text-sm font-subtitulos uppercase dynamic-muted">SOPORTEC</span>
                        </div>
                    </div>
                    <button type="button" onclick="toggleClientSidebar()" class="md:hidden p-1.5 rounded border border-[#588157] text-[#a3b18a] hover:bg-[#588157] hover:text-white cursor-pointer" aria-label="Cerrar menú">
                        ✕
                    </button>
                </div>

                <!-- ETIQUETA DE ROL -->
                <div class="px-2 py-1.5 bg-[#18261f] text-[#a3b18a] text-sm font-mono border border-[#588157] rounded text-center font-bold uppercase">
                    PORTAL CLIENTE // SEGUIMIENTO
                </div>

                <!-- NAVEGACIÓN CLIENTE -->
                <nav class="space-y-1.5 font-subtitulos text-xs">
                    <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-3 py-2.5 rounded transition-colors bg-[#588157] text-white font-bold">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8v-10h-8v10zm0-18v6h8V3h-8z"/></svg>
                            <span>DASHBOARD</span>
                        </div>
                    </a>

                    <a href="{{ route('cliente.cotizaciones') }}" class="flex items-center justify-between px-3 py-2.5 rounded transition-colors dynamic-title hover:bg-[#588157]/40">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                            <span>COTIZACIONES PENDIENTES</span>
                        </div>
                    </a>

                    <a href="{{ route('cliente.historial') }}" class="flex items-center justify-between px-3 py-2.5 rounded transition-colors dynamic-title hover:bg-[#588157]/40">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M13 3c-4.97 0-9 4.03-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42C8.27 19.99 10.51 21 13 21c4.97 0 9-4.03 9-9s-4.03-9-9-9zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/></svg>
                            <span>HISTORIAL PEDIDOS</span>
                        </div>
                    </a>

                    <a href="{{ route('cliente.perfil') }}" class="flex items-center justify-between px-3 py-2.5 rounded transition-colors dynamic-title hover:bg-[#588157]/40">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            <span>MI PERFIL</span>
                        </div>
                    </a>
                </nav>
            </div>

            <!-- CONTROLES INFERIORES SIDENAV -->
            <div class="pt-4 border-t border-[#588157] space-y-3">
                <div class="p-3 admin-box rounded space-y-1">
                    <span class="text-sm dynamic-muted uppercase block">SESIÓN ACTIVA</span>
                    <span class="text-sm dynamic-title font-bold block truncate">{{ Auth::user()->name }}</span>
                    <span class="text-sm text-emerald-400 font-bold uppercase flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span> CLIENTE AUTORIZADO
                    </span>
                </div>

                <button type="button" onclick="toggleTheme()" class="w-full flex items-center gap-2.5 px-3 py-2 rounded text-sm font-subtitulos dynamic-title hover:bg-[#588157]/30 transition-colors">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2c5.52 0 10 4.48 10 10s-4.48 10-10 10S2 17.52 2 12 6.48 2 12 2zm0 18c4.42 0 8-3.58 8-8s-3.58-8-8-8v16z"/></svg>
                    <span>CAMBIAR MODO</span>
                </button>
            </div>
        </aside>

        <!-- ÁREA PRINCIPAL -->
        <div class="flex-grow flex flex-col overflow-x-hidden">
            <!-- HEADER SUPERIOR -->
            <header class="admin-header px-3 py-2.5 sm:px-5 sm:py-3.5 flex items-center justify-between gap-2 border-b border-[#588157]/50 min-w-0">
                <div class="flex items-center gap-2 sm:gap-2.5 min-w-0 flex-1">
                    <button type="button" onclick="toggleClientSidebar()" class="md:hidden shrink-0 p-2 rounded border border-[#588157] text-[#a3b18a] hover:bg-[#588157] hover:text-white cursor-pointer" aria-label="Abrir menú">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="flex items-center gap-1.5 text-xs lg:text-sm font-bold uppercase tracking-wider font-titulos min-w-0">
                        <span class="hidden xl:inline text-[#a3b18a] shrink-0">PORTAL CLIENTE /</span>
                        <span class="lg:hidden dynamic-title truncate">MIS EQUIPOS</span>
                        <span class="hidden lg:inline dynamic-title truncate">RESUMEN DE MIS EQUIPOS</span>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-2.5 shrink-0 max-w-[48%]">
                    <div class="text-right leading-tight min-w-0">
                        <span class="lg:hidden block text-xs font-bold uppercase dynamic-title truncate">{{ explode(' ', trim(Auth::user()->name))[0] }}</span>
                        <span class="hidden lg:block text-sm font-bold uppercase dynamic-title truncate">{{ Auth::user()->name }}</span>
                        <span class="hidden xl:block text-xs dynamic-muted truncate">{{ Auth::user()->email }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="m-0 shrink-0">
                        @csrf
                        <button type="submit" title="Cerrar Sesión" class="p-2 rounded border border-rose-500/40 bg-rose-950/30 text-rose-400 hover:bg-rose-600 hover:text-white transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5.636 5.636a9 9 0 1012.728 0M12 3v9"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </header>

            <!-- CONTENIDO PRINCIPAL: RASTREADOR DE ESTADO PARA TODOS LOS DISPOSITIVOS -->
            <main class="flex-grow p-3.5 sm:p-6 space-y-4 sm:space-y-6 text-xs overflow-y-auto">
                <div class="admin-card p-4 sm:p-6 rounded border-l-4 border-[#588157] flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
                    <div>
                        <h1 class="dynamic-title text-lg font-bold uppercase tracking-wider font-titulos">Estado Actual de sus Dispositivos // {{ Auth::user()->name }}</h1>
                        <p class="dynamic-muted text-sm mt-1">Seguimiento en tiempo real de todas las órdenes activas en taller de reparación.</p>
                    </div>

                    @if(isset($ordenes) && $ordenes->count() > 0)
                        <div class="w-full lg:w-80 relative flex items-center">
                            <svg class="w-4 h-4 text-[#a3b18a] absolute left-3 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z"/>
                            </svg>
                            <input type="text"
                                id="buscador-cliente-dashboard"
                                oninput="filtrarOrdenesClienteDashboard(this.value)"
                                placeholder="Buscar por código (Ej: ST-2026-6255)..."
                                autocomplete="off"
                                class="w-full pl-9 pr-8 py-2 bg-[#18261f] border border-[#588157] text-white placeholder-[#a3b18a]/70 text-sm font-mono rounded focus:outline-none focus:border-[#a3b18a] transition-colors">
                            <button type="button"
                                id="btn-limpiar-cliente-dash"
                                onclick="limpiarBusquedaClienteDash()"
                                title="Limpiar búsqueda"
                                class="hidden absolute right-2.5 text-[#a3b18a] hover:text-white text-xs font-bold cursor-pointer">
                                ✕
                            </button>
                        </div>

                        <div class="w-full lg:w-auto text-center px-4 py-2 admin-box rounded font-bold font-mono shrink-0">
                            TOTAL DISPOSITIVOS: {{ $ordenes->count() }}
                        </div>
                    @endif
                </div>

                @forelse($ordenes ?? [] as $orden)
                    @php
                        $estado = trim($orden->estado ?? 'Pendiente');
                        $esCancelado = ($estado === 'Cancelado');

                        // PASO 1: RECEPCIÓN (Siempre LISTO una vez creada la orden, salvo cancelada)
                        $paso1_ok = in_array($estado, ['Pendiente', 'Diagnosticando', 'Cotizado', 'En_Proceso', 'Terminado', 'Entregado']);

                        // PASO 2: TÉCNICO
                        $paso2_ok = in_array($estado, ['Terminado', 'Entregado']);
                        $paso2_cotizado = ($estado === 'Cotizado');
                        $paso2_pend = in_array($estado, ['Diagnosticando', 'En_Proceso', 'Pendiente']);

                        // PASO 3: RECEPCIÓN & CAJA
                        $paso3_ok = ($estado === 'Entregado');
                        $paso3_pend = ($estado === 'Terminado');
                    @endphp

                    <div class="tarjeta-orden-cliente admin-card p-4 sm:p-6 rounded space-y-6" data-codigo="{{ strtoupper(trim($orden->codigo_servicio)) }}">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-[#588157]/50 pb-3 gap-2.5">
                            <div>
                                <span class="dynamic-muted block text-sm font-subtitulos">CÓDIGO DE ORDEN ACTIVA</span>
                                <div class="flex items-center gap-3">
                                    <span class="dynamic-title text-base font-bold font-mono">{{ $orden->codigo_servicio }}</span>
                                    @if($esCancelado)
                                        <span class="px-2.5 py-0.5 bg-rose-950/80 border border-rose-500 text-rose-400 rounded text-xs font-bold uppercase">ORDEN CANCELADA</span>
                                    @elseif($estado === 'Cotizado')
                                        <a href="{{ route('cliente.cotizaciones') }}" class="px-2.5 py-0.5 bg-amber-500/20 border border-amber-400 text-amber-300 hover:bg-amber-500 hover:text-black rounded text-xs font-bold uppercase transition-colors">
                                            COTIZACIÓN LISTA → REVISAR AHORA
                                        </a>
                                    @endif
                                </div>
                            </div>
                            <div class="text-left sm:text-right">
                                <span class="dynamic-muted block text-sm font-subtitulos">EQUIPO REGISTRADO</span>
                                <span class="dynamic-title font-bold uppercase">{{ $orden->marca }} {{ $orden->modelo }} ({{ $orden->numero_serie }})</span>
                            </div>
                        </div>

                        <!-- LÍNEA DE TIEMPO DEL PROCESO OPERATIVO -->
                        <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 pt-2">
                            <!-- PASO 1: RECEPCIÓN -->
                            <div class="relative p-4 rounded border {{ $paso1_ok ? 'border-emerald-500 bg-emerald-950/25 text-emerald-400' : ($esCancelado ? 'border-rose-500/60 bg-rose-950/20 text-rose-400' : 'admin-box opacity-60') }}">
                                <div class="flex items-start justify-between gap-2 mb-2.5">
                                <div class="shrink-0"><svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M20 4H4v2h16V4zm1 10v-2l-1-5H4l-1 5v2h1v6h10v-6h4v6h2v-6h1zm-9 4H6v-4h6v4z"/></svg></div>
                                <span class="text-sm font-bold uppercase tracking-wider {{ $paso1_ok ? 'text-emerald-400' : ($esCancelado ? 'text-rose-400' : 'dynamic-muted') }} text-right leading-tight">
                                    {{ $paso1_ok ? 'LISTO' : ($esCancelado ? 'CANCELADO' : 'AUN NO REALIZADO') }}
                                </span>
                            </div>
                                <span class="font-bold block text-sm font-subtitulos">1. RECEPCIÓN</span>
                                <span class="text-[13px] block mt-1 opacity-90">Registro formal de la orden e ingreso al taller.</span>
                            </div>

                            <!-- PASO 2: TÉCNICO -->
                            <div class="relative p-4 rounded border {{ $paso2_ok ? 'border-emerald-500 bg-emerald-950/25 text-emerald-400' : ($paso2_cotizado ? 'border-amber-400 bg-amber-950/25 text-amber-300' : ($paso2_pend ? 'border-[#a3b18a] bg-[#588157]/25 dynamic-title' : ($esCancelado ? 'border-rose-500/60 bg-rose-950/20 text-rose-400' : 'admin-box opacity-60'))) }}">
                                <div class="flex items-start justify-between gap-2 mb-2.5">
                                <div class="shrink-0"><svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.4-2.4c.4-.4.4-1 0-1.3z"/></svg></div>
                                <span class="text-sm font-bold uppercase tracking-wider {{ $paso2_ok ? 'text-emerald-400' : ($paso2_cotizado ? 'text-amber-300' : ($paso2_pend ? 'text-[#a3b18a]' : ($esCancelado ? 'text-rose-400' : 'dynamic-muted'))) }} text-right leading-tight">
                                    @if($paso2_ok)
                                        LISTO
                                    @elseif($paso2_cotizado)
                                        ESPERANDO AUTORIZACIÓN
                                    @elseif($estado === 'En_Proceso')
                                        EN REPARACIÓN
                                    @elseif($estado === 'Diagnosticando')
                                        DIAGNOSTICANDO
                                    @elseif($estado === 'Pendiente')
                                        EN COLA DE TALLER
                                    @elseif($esCancelado)
                                        CANCELADO
                                    @else
                                        AUN NO REALIZADO
                                    @endif
                                </span>
                            </div>
                                <span class="font-bold block text-sm font-subtitulos">2. TÉCNICO</span>
                                <span class="text-[13px] block mt-1 opacity-90">Diagnóstico, cotización de piezas y ensamblado.</span>
                            </div>

                            <!-- PASO 3: RECEPCIÓN & CAJA -->
                            <div class="relative p-4 rounded border {{ $paso3_ok ? 'border-emerald-500 bg-emerald-950/25 text-emerald-400' : ($paso3_pend ? 'border-amber-400 bg-amber-950/25 text-amber-300' : 'admin-box opacity-60') }}">
                                <div class="flex items-start justify-between gap-2 mb-2.5">
                                <div class="shrink-0"><svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M19 14V6c0-1.1-.9-2-2-2H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zm-9-1c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3zm13-6v11c0 1.1-.9 2-2 2H4v-2h17V7h2z"/></svg></div>
                                <span class="text-sm font-bold uppercase tracking-wider {{ $paso3_ok ? 'text-emerald-400' : ($paso3_pend ? 'text-amber-300' : 'dynamic-muted') }} text-right leading-tight">
                                    {{ $paso3_ok ? 'ENTREGADO' : ($paso3_pend ? 'LISTO PARA RETIRO' : 'AUN NO REALIZADO') }}
                                </span>
                            </div>
                                <span class="font-bold block text-sm font-subtitulos">3. RECEPCIÓN & CAJA</span>
                                <span class="text-[13px] block mt-1 opacity-90">Finiquito de liquidación, entrega física y ticket final.</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="admin-card p-8 rounded text-center">
                        <svg class="w-10 h-10 fill-current mx-auto mb-3 dynamic-muted" viewBox="0 0 24 24"><path d="M20 18c1.1 0 1.99-.9 1.99-2L22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2H0v2h24v-2h-4zM4 6h16v10H4V6z"/></svg>
                        <p class="text-sm font-bold dynamic-title">No tienes ningún equipo en proceso activo de reparación en este momento.</p>
                    </div>
                @endforelse

                <div id="vacio-cliente-dashboard" class="hidden admin-card p-8 rounded text-center">
                    <p class="text-sm font-bold dynamic-title font-mono">No se encontró ninguna orden con ese Código de Servicio.</p>
                </div>

                <script>
                function filtrarOrdenesClienteDashboard(valor) {
                    const filtro = valor.trim().toUpperCase();
                    const btn = document.getElementById('btn-limpiar-cliente-dash');
                    if (btn) btn.classList.toggle('hidden', filtro.length === 0);

                    const tarjetas = document.querySelectorAll('.tarjeta-orden-cliente');
                    let visibles = 0;

                    tarjetas.forEach(function (card) {
                        const codigo = (card.getAttribute('data-codigo') || '').toUpperCase();
                        if (filtro === '' || codigo.includes(filtro)) {
                            card.classList.remove('hidden');
                            visibles++;
                        } else {
                            card.classList.add('hidden');
                        }
                    });

                    const vacio = document.getElementById('vacio-cliente-dashboard');
                    if (vacio) vacio.classList.toggle('hidden', visibles > 0 || tarjetas.length === 0);
                }

                function limpiarBusquedaClienteDash() {
                    const input = document.getElementById('buscador-cliente-dashboard');
                    if (input) {
                        input.value = '';
                        filtrarOrdenesClienteDashboard('');
                        input.focus();
                    }
                }
                </script>
            </main>
        </div>
    </div>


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
</x-app-layout>