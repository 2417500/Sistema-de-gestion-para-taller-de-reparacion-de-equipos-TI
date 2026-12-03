<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TecnoFix Solutions | SoporTec</title>

    <!-- FUENTES OFICIALES (TITULOS: Amaranth | SUBTITULOS: Karla | TEXTO: Jost) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amaranth:ital,wght@0,400;0,700;1,400;1,700&family=Jost:ital,wght@0,100..900;1,100..900&family=Karla:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    
    <!-- TAILWIND CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'dust-grey': '#dad7cd',
                        'dry-sage': '#a3b18a',
                        'fern': '#588157',
                        'hunter-green': '#3a5a40',
                        'pine-teal': '#344e41',
                    }
                }
            }
        }
    </script>

    <style>
        /* APLICACIÓN ESTRICTA DE TIPOGRAFÍAS */
        h1, h2, h3, .font-titulos { 
            font-family: 'Amaranth', sans-serif !important; 
        }
        h4, h5, h6, .font-subtitulos { 
            font-family: 'Karla', sans-serif !important; 
        }
        body, p, input, button, span, a, td, th, li, textarea, div { 
            font-family: 'Jost', sans-serif !important; 
        }

        /* MODO OSCURO (PREDETERMINADO - TONALIDAD PROFUNDA WORKBENCH) */
        :root {
            --bg-main: #1d2e26;
            --bg-sidebar: #16241d;
            --bg-card: #24382e;
            --bg-box: #16241d;
            --border-color: #588157;
            --text-title: #ffffff;
            --text-body: #dad7cd;
            --text-muted: #a3b18a;
            --text-highlight: #a3b18a;
            --bg-input: #16241d;
            --footer-bg: #16241d;
        }

        /* MODO CLARO (ALTO CONTRASTE CORREGIDO) */
        html.light-mode {
            --bg-main: #dad7cd;
            --bg-sidebar: #a3b18a;
            --bg-card: #ffffff;
            --bg-box: #eef2e6;
            --border-color: #588157;
            --text-title: #1e3328;
            --text-body: #2c4236;
            --text-muted: #416350;
            --text-highlight: #b45309;
            --bg-input: #ffffff;
            --footer-bg: #a3b18a;
        }

        body {
            background-color: var(--bg-main) !important;
            color: var(--text-body) !important;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .dynamic-sidebar {
            background-color: var(--bg-sidebar) !important;
            border-color: var(--border-color) !important;
        }

        .dynamic-card {
            background-color: var(--bg-card) !important;
            border-color: var(--border-color) !important;
            color: var(--text-body) !important;
        }

        .dynamic-box {
            background-color: var(--bg-box) !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-title) !important;
        }

        .dynamic-title {
            color: var(--text-title) !important;
        }

        .dynamic-muted {
            color: var(--text-muted) !important;
        }

        .dynamic-highlight {
            color: var(--text-highlight) !important;
        }

        .dynamic-footer {
            background-color: var(--footer-bg) !important;
            border-color: var(--border-color) !important;
        }
    </style>
</head>
<body class="min-h-screen pl-16 flex flex-col justify-between">

    <!-- NAVBAR VERTICAL INTERACTIVO (FIJO A LA IZQUIERDA) -->
    <aside class="group dynamic-sidebar fixed left-0 top-0 h-full w-16 hover:w-64 border-r transition-all duration-300 ease-in-out z-50 flex flex-col justify-between p-3 overflow-hidden shadow-2xl">
        
        <div class="space-y-6">
            <!-- LOGO/MARCA -->
            <div class="flex items-center gap-3 pb-3 border-b border-[#588157]">
                <div class="w-10 h-10 min-w-[2.5rem] bg-[#588157] text-[#dad7cd] font-bold flex items-center justify-center rounded text-sm shadow">
                    SF
                </div>
                <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                    <h1 class="text-sm font-bold dynamic-title leading-none font-titulos">TECNOFIX</h1>
                    <span class="text-[10px] dynamic-title font-subtitulos uppercase">SOPORTEC</span>
                </div>
            </div>

            <!-- MENU NAVEGACIÓN SVG CON TEXTOS -->
            <div class="space-y-3 pt-1">
                <div class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/70 bg-[#588157]/15">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[11px] font-bold dynamic-title uppercase font-subtitulos">Garantía Oficial</div>
                        <div class="text-[10px] dynamic-muted font-mono">90 Días Naturales</div>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/70 bg-[#588157]/15">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[11px] font-bold dynamic-title uppercase font-subtitulos">Diagnóstico $0</div>
                        <div class="text-[10px] dynamic-muted font-mono">Lun-Vie 08:00 - 19:00</div>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/70 bg-[#588157]/15">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[11px] font-bold dynamic-title uppercase font-subtitulos">Fidelidad 15%</div>
                        <div class="text-[10px] dynamic-muted font-mono">A partir del 6º equipo</div>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/70 bg-[#588157]/15">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[11px] font-bold dynamic-title uppercase font-subtitulos">Lab Central</div>
                        <div class="text-[10px] dynamic-muted font-mono">Av. Tecnológica 1024</div>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/70 bg-[#588157]/15">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[11px] font-bold dynamic-title uppercase font-subtitulos">Mesa de Control</div>
                        <div class="text-[10px] dynamic-muted font-mono">+52 (55) 8920-8324</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CONTROLES BASE -->
        <div class="space-y-3 pt-3 border-t border-[#588157]">
            <!-- TEMA CLARO / OSCURO -->
            <button onclick="toggleTheme()" class="w-full flex items-center gap-4 px-2.5 py-2.5 rounded text-xs dynamic-title hover:bg-[#588157] hover:text-white transition-colors">
                <svg class="w-5 h-5 min-w-[1.25rem] fill-current" viewBox="0 0 24 24"><path d="M12 2c5.52 0 10 4.48 10 10s-4.48 10-10 10S2 17.52 2 12 6.48 2 12 2zm0 18c4.42 0 8-3.58 8-8s-3.58-8-8-8v16z"/></svg>
                <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap font-subtitulos font-bold uppercase text-[10px]">TEMA CLARO / OSCURO</span>
            </button>

            <!-- ACCESO SISTEMA -->
            @auth
                <a href="{{ route('dashboard') }}" class="w-full flex items-center gap-4 px-2.5 py-3 rounded text-xs font-bold bg-[#a3b18a] text-[#344e41] hover:bg-[#dad7cd] transition-colors uppercase">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8v-10h-8v10zm0-18v6h8V3h-8z"/></svg>
                    <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap font-bold uppercase text-[10px]">IR A MI WORKBENCH</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="w-full flex items-center gap-4 px-2.5 py-3 rounded text-xs font-bold bg-[#a3b18a] text-[#344e41] hover:bg-[#dad7cd] transition-colors uppercase">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                    <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap font-bold uppercase text-[10px]">ACCESO SISTEMA</span>
                </a>
            @endauth
        </div>
    </aside>

    <!-- CONTENEDOR PRINCIPAL AUTOCENTRADO CON MAX-WIDTH -->
    <main class="w-full max-w-7xl mx-auto p-6 md:p-10 space-y-10">

        <!-- HERO SECTION NOIR WORKBENCH -->
        <div class="relative dynamic-card p-8 md:p-12 overflow-hidden border rounded shadow-xl">
            <div class="flex justify-between items-center mb-6 pb-4 border-b border-[#588157] font-mono text-xs">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-[#588157] animate-ping rounded-full"></span>
                    <span class="font-bold tracking-widest uppercase dynamic-title font-subtitulos">PORTAL DE ATENCIÓN AL CLIENTE</span>
                </div>
            </div>

            <div class="max-w-3xl space-y-6 relative z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-[#24382c] border border-[#588157] rounded">
                    <span class="w-2 h-2 bg-[#a3b18a] animate-ping rounded-full"></span>
                    <span class="font-bold tracking-wider uppercase text-xs font-subtitulos text-[#a3b18a]">
                        REVISIÓN Y DIAGNÓSTICO SIN COSTO ($0)
                    </span>
                </div>

                <h1 class="font-titulos font-bold tracking-tight dynamic-title uppercase text-3xl md:text-4xl leading-tight">
                    Reparación Profesional y Confiable para tus Computadoras y Equipos.
                </h1>

                <p class="text-base leading-relaxed max-w-2xl">
                    En TecnoFix Solutions (SoporTec) cuidamos tu equipo como si fuera nuestro. Revisamos tu computadora sin costo, te explicamos el problema con claridad y te damos un presupuesto justo antes de realizar cualquier reparación.
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-6 py-3 bg-[#588157] text-white font-bold text-xs uppercase tracking-wider rounded border border-[#588157] hover:bg-[#a3b18a] hover:text-[#344e41] transition-all flex items-center gap-2">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8v-10h-8v10zm0-18v6h8V3h-8z"/></svg>
                            <span>Ir a Mi Panel de Seguimiento</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-6 py-3 bg-[#588157] text-white font-bold text-xs uppercase tracking-wider rounded border border-[#588157] hover:bg-[#a3b18a] hover:text-[#344e41] transition-all flex items-center gap-2">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                            <span>Iniciar Sesión en el Sistema</span>
                        </a>
                    @endauth
                </div>
            </div>

            <div class="absolute right-0 bottom-0 opacity-20 pointer-events-none select-none text-right pr-6 pb-4 hidden lg:block font-mono text-xs dynamic-muted">
                <div>// ATENCIÓN PERSONALIZADA</div>
                <div>// DIAGNÓSTICO EN 24-48 HRS</div>
                <div>// GARANTÍA EN CADA SERVICIO</div>
            </div>
        </div>

                <!-- SERVICIOS Y SOLUCIONES PARA EL CLIENTE -->
        <div id="especialidades" class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#588157] pb-3">
                <div class="flex items-center gap-3">
                    <svg class="w-6 h-6 fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M9 3v2H7c-1.1 0-2 .9-2 2v2H3v2h2v2H3v2h2v2c0 1.1.9 2 2 2h2v2h2v-2h2v2h2v-2h2c1.1 0 2-.9 2-2v-2h2v-2h-2v-2h2V9h-2V7c0-1.1-.9-2-2-2h-2V3h-2v2h-2V3H9zm8 14H7V7h10v10zm-8-8h6v6H9V9z"/></svg>
                    <h2 class="font-titulos font-bold dynamic-title uppercase text-xl">¿Cómo Podemos Ayudarte?</h2>
                </div>
                <span class="text-xs font-mono opacity-80">SOLUCIONES PARA TU EQUIPO</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="dynamic-card p-5 border border-[#588157]/60 hover:border-[#a3b18a] transition-colors rounded shadow flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="px-2 py-0.5 bg-[#588157]/20 border border-[#588157] text-[#a3b18a] font-mono text-[10px] uppercase rounded font-bold">REPARACIÓN DE FALLAS</span>
                            <svg class="w-5 h-5 fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M17 17H7V7h10v10zm-8-8v6h6V9H9zm12 2v2h-2v2h2v2h-2v2c0 1.1-.9 2-2 2h-2v2h-2v-2h-2v2H9v-2H7c-1.1 0-2-.9-2-2v-2H3v-2h2v-2H3V9h2V7c-1.1.9-2 2-2h2V3h2v2h2V3h2v2h2c1.1 0 2 .9 2 2v2h2v2h-2z"/></svg>
                        </div>
                        <h3 class="font-titulos dynamic-title font-bold text-sm uppercase pt-1">Equipos que no Encienden</h3>
                        <p class="text-xs leading-relaxed opacity-90">
                            Reparamos tarjetas madre, puertos de carga, pantallas y fallas eléctricas sin obligarte a comprar un equipo nuevo.
                        </p>
                    </div>
                    <div class="pt-2 border-t border-[#588157]/30 flex justify-between items-center font-mono text-[10px] dynamic-muted">
                        <span>REPARACIÓN SEGURA</span>
                        <span class="font-bold text-[#a3b18a]">PIEZAS VERIFICADAS</span>
                    </div>
                </div>

                <div class="dynamic-card p-5 border border-[#588157]/60 hover:border-[#a3b18a] transition-colors rounded shadow flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="px-2 py-0.5 bg-[#588157]/20 border border-[#588157] text-[#a3b18a] font-mono text-[10px] uppercase rounded font-bold">NEGOCIOS Y OFICINAS</span>
                            <svg class="w-5 h-5 fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M4 1h16c1.1 0 2 .9 2 2v4c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V3c0-1.1.9-2 2-2zm0 8h16c1.1 0 2 .9 2 2v4c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2v-4c0-1.1.9-2 2-2zm0 8h16c1.1 0 2 .9 2 2v2c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2v-2c0-1.1.9-2 2-2zM6 4v2h2V4H6zm0 8v2h2v-2H6zm0 8v1h2v-1H6z"/></svg>
                        </div>
                        <h3 class="font-titulos dynamic-title font-bold text-sm uppercase pt-1">Computadoras de Trabajo</h3>
                        <p class="text-xs leading-relaxed opacity-90">
                            Atención prioritaria para laptops, computadoras de escritorio y servidores de oficina para que tu negocio no se detenga.
                        </p>
                    </div>
                    <div class="pt-2 border-t border-[#588157]/30 flex justify-between items-center font-mono text-[10px] dynamic-muted">
                        <span>ATENCIÓN RÁPIDA</span>
                        <span class="font-bold text-[#a3b18a]">USO EMPRESARIAL</span>
                    </div>
                </div>

                <div class="dynamic-card p-5 border border-[#588157]/60 hover:border-[#a3b18a] transition-colors rounded shadow flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="px-2 py-0.5 bg-[#588157]/20 border border-[#588157] text-[#a3b18a] font-mono text-[10px] uppercase rounded font-bold">TUS ARCHIVOS A SALVO</span>
                            <svg class="w-5 h-5 fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M12 3C7.58 3 4 4.79 4 7v10c0 2.21 3.58 4 8 4s8-1.79 8-4V7c0-2.21-3.58-4-8-4zm0 2c3.87 0 6 1.5 6 2s-2.13 2-6 2-6-1.5-6-2 2.13-2 6-2zm0 14c-3.87 0-6-1.5-6-2v-2.23c1.61.78 3.72 1.23 6 1.23s4.39-.45 6-1.23V17c0 .5-2.13 2-6 2zm0-5c-3.87 0-6-1.5-6-2V9.77C7.61 10.55 9.72 11 12 11s4.39-.45 6-1.23V12c0 .5-2.13 2-6 2z"/></svg>
                        </div>
                        <h3 class="font-titulos dynamic-title font-bold text-sm uppercase pt-1">Respaldo y Rescate de Datos</h3>
                        <p class="text-xs leading-relaxed opacity-90">
                            Recuperamos tus documentos, fotos y programas de discos dañados o equipos lentos con total privacidad y cuidado.
                        </p>
                    </div>
                    <div class="pt-2 border-t border-[#588157]/30 flex justify-between items-center font-mono text-[10px] dynamic-muted">
                        <span>100% CONFIDENCIAL</span>
                        <span class="font-bold text-[#a3b18a]">RESPALDO SEGURO</span>
                    </div>
                </div>

                <div class="dynamic-card p-5 border border-[#588157]/60 hover:border-[#a3b18a] transition-colors rounded shadow flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="px-2 py-0.5 bg-[#588157]/20 border border-[#588157] text-[#a3b18a] font-mono text-[10px] uppercase rounded font-bold">MANTENIMIENTO</span>
                            <svg class="w-5 h-5 fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M15 13V5c0-1.66-1.34-3-3-3S9 3.34 9 5v8c-1.21.91-2 2.37-2 4 0 2.76 2.24 5 5 5s5-2.24 5-5c0-1.63-.79-3.09-2-4zm-4-8c0-.55.45-1 1-1s1 .45 1 1h-1v1h1v2h-1v1h1v2h-2V5z"/></svg>
                        </div>
                        <h3 class="font-titulos dynamic-title font-bold text-sm uppercase pt-1">Limpieza y Mayor Velocidad</h3>
                        <p class="text-xs leading-relaxed opacity-90">
                            Eliminamos el sobrecalentamiento y el ruido del ventilador, dejando tu computadora más rápida, fresca y lista para usarse.
                        </p>
                    </div>
                    <div class="pt-2 border-t border-[#588157]/30 flex justify-between items-center font-mono text-[10px] dynamic-muted">
                        <span>PRUEBA COMPLETA</span>
                        <span class="font-bold text-[#a3b18a]">LISTO PARA USAR</span>
                    </div>
                </div>
            </div>

            <!-- FRANJA DE MARCAS Y TRANSPARENCIA -->
            <div class="dynamic-box p-4 border border-[#588157]/70 rounded flex flex-col md:flex-row items-start md:items-center justify-between gap-4 text-xs font-mono">
                <div class="flex items-center gap-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#a3b18a] shrink-0"></span>
                    <span class="dynamic-title font-bold uppercase">ATENDEMOS TODAS LAS MARCAS:</span>
                    <span class="opacity-85">HP • Dell • Lenovo • Apple MacBook • ASUS • Acer • MSI y equipos armados</span>
                </div>
                <span class="px-3 py-1 bg-[#588157]/20 border border-[#588157] text-[#a3b18a] rounded font-bold shrink-0">
                    AVANCE EN TIEMPO REAL DESDE TU CUENTA
                </span>
            </div>
        </div>

        <div id="taller" class="space-y-6">
            <div class="flex items-center justify-between border-b border-[#588157] pb-3">
                <div class="flex items-center gap-3">
                    <svg class="w-6 h-6 fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.4-2.4c.4-.4.4-1 0-1.3z"/></svg>
                    <h2 class="font-titulos font-bold dynamic-title uppercase text-xl">¿Cómo Funciona Nuestro Servicio?</h2>
                </div>
                <span class="text-xs font-mono opacity-80">PASO A PASO</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="dynamic-card p-5 border-t-4 border-[#588157] rounded shadow">
                    <div class="text-[10px] uppercase font-mono mb-2 font-bold dynamic-muted">FASE 01</div>
                    <h3 class="font-titulos dynamic-title font-bold text-sm uppercase mb-2">Ingreso & Registro</h3>
                    <p class="text-xs leading-normal">
                        Recepción formal, revisión física de tu equipo, registro con fotografías y entrega de tu comprobante de recepción.
                    </p>
                </div>

                <div class="dynamic-card p-5 border-t-4 border-[#588157] rounded shadow">
                    <div class="text-[10px] uppercase font-mono mb-2 font-bold dynamic-muted">FASE 02</div>
                    <h3 class="font-titulos dynamic-title font-bold text-sm uppercase mb-2">Diagnóstico ($0)</h3>
                    <p class="text-xs leading-normal">
                        Revisamos a fondo tu equipo para detectar la falla exacta sin ningún costo ni compromiso.
                    </p>
                </div>

                <div class="dynamic-card p-5 border-t-4 border-[#588157] rounded shadow">
                    <div class="text-[10px] uppercase font-mono mb-2 font-bold dynamic-muted">FASE 03</div>
                    <h3 class="font-titulos dynamic-title font-bold text-sm uppercase mb-2">Cotización</h3>
                    <p class="text-xs leading-normal">
                        Presupuesto digital transparente desglosando mano de obra y refacciones con aprobación en línea.
                    </p>
                </div>

                <div class="dynamic-card p-5 border-t-4 border-[#588157] rounded shadow">
                    <div class="text-[10px] uppercase font-mono mb-2 font-bold dynamic-muted">FASE 04</div>
                    <h3 class="font-titulos dynamic-title font-bold text-sm uppercase mb-2">Reparación & QA</h3>
                    <p class="text-xs leading-normal">
                        Reparamos tu equipo con refacciones de calidad y verificamos su buen funcionamiento antes de entregarlo.
                    </p>
                </div>

                <div class="dynamic-card p-5 border-t-4 border-[#344e41] rounded shadow">
                    <div class="text-[10px] uppercase font-mono mb-2 font-bold dynamic-muted">FASE 05</div>
                    <h3 class="font-titulos dynamic-title font-bold text-sm uppercase mb-2">Entrega & Descuento</h3>
                    <p class="text-xs leading-normal">
                        Emisión de factura y póliza de garantía de 90 días. Descuento del 15% directo a partir del 6º equipo.
                    </p>
                </div>
            </div>
        </div>

        <!-- FIDELIDAD Y HORARIOS DETALLADOS -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- TARJETA DESCUENTO FIDELIDAD -->
            <div class="dynamic-card p-6 border-l-4 border-[#588157] rounded shadow-md">
                <svg class="w-7 h-7 fill-current text-[#588157] mb-2" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                <h3 class="font-titulos font-bold dynamic-title uppercase text-base mb-2">Descuento de Fidelidad: 15% al Superar 5 Equipos</h3>
                <p class="text-xs leading-relaxed mb-4">
                    El sistema detecta automáticamente el historial de su cuenta. Una vez que registra y repara más de 5 equipos con nosotros, todas las órdenes subsecuentes reciben un <strong class="dynamic-title font-bold">descuento automático del 15%</strong> reflejado en su ticket de entrega.
                </p>
                <!-- CAJA DE REGLA CORREGIDA PARA ALTO CONTRASTE -->
                <div class="dynamic-box p-3 font-mono text-xs rounded font-bold">
                    REGLA: EQUIPOS_REPARADOS_COUNT > 5 → APLICA_DESCUENTO = TRUE (-15%)
                </div>
            </div>

            <!-- TARJETA HORARIOS Y TIEMPOS DE RESPUESTA -->
            <div class="dynamic-card p-6 border-l-4 border-[#588157] rounded shadow-md">
                <svg class="w-7 h-7 fill-current text-[#588157] mb-2" viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
                <h3 class="font-titulos font-bold dynamic-title uppercase text-base mb-2">Horarios & Tiempos de Respuesta</h3>
                <ul class="text-xs font-mono space-y-2.5 mb-4">
                    <li class="flex justify-between border-b border-[#588157]/40 pb-1.5">
                        <span class="opacity-90">Lunes a Viernes:</span> 
                        <span class="dynamic-title font-bold">08:00 - 19:00 hrs</span>
                    </li>
                    <li class="flex justify-between border-b border-[#588157]/40 pb-1.5">
                        <span class="opacity-90">Sábados:</span> 
                        <span class="dynamic-title font-bold">09:00 - 15:00 hrs</span>
                    </li>
                    <li class="flex justify-between pt-1 font-bold">
                        <span class="dynamic-muted">Tiempo de Diagnóstico:</span> 
                        <span class="dynamic-title">24 a 48 Horas Garantizado</span>
                    </li>
                </ul>
                <div class="dynamic-box p-2.5 font-mono text-xs rounded font-bold">
                    UBICACIÓN: LAB CENTRAL - AV. TECNOLÓGICA 1024
                </div>
            </div>
        </div>

    </main>

    <!-- FOOTER INFERIOR CENTRADO -->
    <footer class="w-full dynamic-footer border-t pt-10 pb-6 px-6 md:px-12 text-xs mt-10">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8 pb-8 border-b border-[#588157]">
            
            <!-- COLUMNA 1: TECNOFIX SOLUTIONS -->
            <div class="space-y-3">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 bg-[#588157] text-white font-bold flex items-center justify-center rounded text-xs">
                        SF
                    </div>
                    <span class="font-bold dynamic-title font-titulos text-sm">TECNOFIX SOLUTIONS</span>
                </div>
                <p class="dynamic-title text-[11px] leading-relaxed">
                    Plataforma integral SoporTec para el diagnóstico, reparación, control de refacciones y gestión del ciclo de vida de hardware informático.
                </p>
                <div class="text-[10px] font-mono font-bold dynamic-muted">
                    SERVICIO PROFESIONAL Y TRANSPARENTE PARA TU EQUIPO
                </div>
            </div>

            <!-- COLUMNA 2: HORARIOS DE TALLER -->
            <div id="horarios" class="space-y-3">
                <h4 class="font-bold dynamic-title uppercase font-subtitulos tracking-wider">HORARIOS DE TALLER</h4>
                <ul class="space-y-1.5 text-[11px]">
                    <li class="flex justify-between"><span class="dynamic-title">Lunes a Viernes:</span> <span class="font-mono font-bold dynamic-title">08:00 - 19:00</span></li>
                    <li class="flex justify-between"><span class="dynamic-title">Sábados:</span> <span class="font-mono font-bold dynamic-title">09:00 - 15:00</span></li>
                    <li class="flex justify-between pt-1 border-t border-[#588157]/50"><span class="font-bold dynamic-muted">Recepción Emergencias:</span> <span class="font-mono font-bold dynamic-title">24/7 Portal</span></li>
                </ul>
            </div>

            <!-- COLUMNA 3: POLÍTICAS DE SERVICIO -->
            <div id="politicas" class="space-y-3">
                <h4 class="font-bold dynamic-title uppercase font-subtitulos tracking-wider">POLÍTICAS DE SERVICIO</h4>
                <ul class="space-y-1.5 text-[11px] dynamic-title list-disc list-inside">
                    <li>Diagnóstico inicial sin costo ni compromiso.</li>
                    <li>Garantía de 90 días naturales en toda reparación.</li>
                    <li>Sustitución con piezas originales verificadas por almacén.</li>
                    <li>Descuento fidelidad: 15% directo a partir del 6° equipo.</li>
                </ul>
            </div>

            <!-- COLUMNA 4: UBICACIÓN DE LABORATORIO -->
            <div id="ubicacion" class="space-y-3">
                <h4 class="font-bold dynamic-title uppercase font-subtitulos tracking-wider">UBICACIÓN DE LABORATORIO</h4>
                <p class="dynamic-title text-[11px] leading-relaxed">
                    Av. Tecnológica 1024, Edificio Alfa, Lab 3B
                </p>
                <p class="dynamic-title text-[11px]">
                    Mesa de Control: <span class="font-bold">soporte@tecnofix.local</span>
                </p>
                <p class="dynamic-title text-[11px]">
                    Línea Directa: <span class="font-bold">+52 (55) 8920-8324</span>
                </p>
            </div>

        </div>

        <!-- BARRA DERECHOS Y SEGURIDAD -->
        <div class="max-w-7xl mx-auto pt-4 flex flex-col sm:flex-row justify-between items-center text-[10px] font-mono dynamic-title">
            <div>
                © 2026 TecnoFix Solutions. Todos los derechos reservados. SoporTec Architecture
            </div>
            <div class="font-bold uppercase">
                [SEC-LEVEL: CERTIFIED NOIR BENCH]
            </div>
        </div>
    </footer>

    <!-- SCRIPT TEMA CLARO / OSCURO -->
    <script>
        function toggleTheme() {
            document.documentElement.classList.toggle('light-mode');
            const isLight = document.documentElement.classList.contains('light-mode');
            localStorage.setItem('theme', isLight ? 'light' : 'dark');
        }

        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.add('light-mode');
        }
    </script>
</body>
</html>