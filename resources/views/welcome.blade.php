<!DOCTYPE html>
<html lang="es" class="dark scroll-smooth">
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
        h1, h2, h3, .font-titulos { font-family: 'Amaranth', sans-serif !important; }
        h4, h5, h6, .font-subtitulos { font-family: 'Karla', sans-serif !important; }
        body, p, input, button, span, a, td, th, li, textarea, div { font-family: 'Jost', sans-serif !important; }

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
            --grid-line: rgba(88, 129, 87, 0.14);
        }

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
            --grid-line: rgba(58, 90, 64, 0.10);
        }

        body {
            background-color: var(--bg-main) !important;
            color: var(--text-body) !important;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .tech-grid-bg {
            background-image: 
                linear-gradient(to right, var(--grid-line) 1px, transparent 1px),
                linear-gradient(to bottom, var(--grid-line) 1px, transparent 1px);
            background-size: 28px 28px;
        }

        .dynamic-sidebar { background-color: var(--bg-sidebar) !important; border-color: var(--border-color) !important; }
        .dynamic-card { background-color: var(--bg-card) !important; border-color: var(--border-color) !important; color: var(--text-body) !important; }
        .dynamic-box { background-color: var(--bg-box) !important; border: 1px solid var(--border-color) !important; color: var(--text-title) !important; }
        .dynamic-title { color: var(--text-title) !important; }
        .dynamic-muted { color: var(--text-muted) !important; }
        .dynamic-highlight { color: var(--text-highlight) !important; }
        .dynamic-footer { background-color: var(--footer-bg) !important; border-color: var(--border-color) !important; }

        /* Animación suave para desplegar tarjetas de servicio */
        .service-details {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: max-height 0.35s ease, opacity 0.3s ease, margin-top 0.3s ease;
        }
        .service-card.is-open .service-details {
            max-height: 260px;
            opacity: 1;
            margin-top: 1rem;
        }
        .service-card .chevron-icon {
            transition: transform 0.3s ease;
        }
        .service-card.is-open .chevron-icon {
            transform: rotate(180deg);
        }
    </style>
</head>
<body class="min-h-screen lg:pl-16 flex flex-col justify-between selection:bg-[#588157] selection:text-white overflow-x-hidden">

    <!-- NAVBAR VERTICAL INTERACTIVO (FIJO A LA IZQUIERDA - INTACTO) -->
    <aside class="hidden lg:flex group dynamic-sidebar fixed left-0 top-0 h-full w-16 hover:w-64 border-r transition-all duration-300 ease-in-out z-50 flex-col justify-between p-3 overflow-hidden shadow-2xl">
        
        <div class="space-y-6">
            <!-- LOGO/MARCA -->
            <div class="flex items-center gap-3 pb-3 border-b border-[#588157]">
                <div class="w-10 h-10 min-w-[2.5rem] bg-[#588157] text-[#dad7cd] font-bold flex items-center justify-center rounded text-sm shadow">
                    SF
                </div>
                <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                    <h1 class="text-sm font-bold dynamic-title leading-none font-titulos">TECNOFIX</h1>
                    <span class="text-xs dynamic-muted font-subtitulos uppercase tracking-wider">SOPORTEC</span>
                </div>
            </div>

            <!-- INDICADORES INFORMATIVOS LATERALES (SOLO LECTURA) -->
            <div class="space-y-3 pt-1 select-none">
                <div class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/70 bg-[#588157]/15">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[13px] font-bold dynamic-title uppercase font-subtitulos">Portal SoporTec</div>
                        <div class="text-xs dynamic-muted font-mono">Atención Integral TI</div>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/70 bg-[#588157]/15">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[13px] font-bold dynamic-title uppercase font-subtitulos">Especialidades</div>
                        <div class="text-xs dynamic-muted font-mono">4 Áreas de Soporte</div>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/70 bg-[#588157]/15">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[13px] font-bold dynamic-title uppercase font-subtitulos">Proceso Técnico</div>
                        <div class="text-xs dynamic-muted font-mono">5 Etapas Trazables</div>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/70 bg-[#588157]/15">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[13px] font-bold dynamic-title uppercase font-subtitulos">Respaldo Oficial</div>
                        <div class="text-xs dynamic-muted font-mono">Piezas Verificadas</div>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/70 bg-[#588157]/15">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[13px] font-bold dynamic-title uppercase font-subtitulos">Cotización Digital</div>
                        <div class="text-xs dynamic-muted font-mono">Presupuesto en Línea</div>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/70 bg-[#588157]/15">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[13px] font-bold dynamic-title uppercase font-subtitulos">Seguimiento Vivo</div>
                        <div class="text-xs dynamic-muted font-mono">Estatus y Evidencia</div>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/70 bg-[#588157]/15">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M20 18c1.1 0 1.99-.9 1.99-2L22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2H0v2h24v-2h-4zM4 6h16v10H4V6z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[13px] font-bold dynamic-title uppercase font-subtitulos">Equipos Soportados</div>
                        <div class="text-xs dynamic-muted font-mono">Hardware y Marcas</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CONTROLES BASE -->
        <div class="space-y-3 pt-3 border-t border-[#588157]">
            <button onclick="toggleTheme()" class="w-full flex items-center gap-4 px-2.5 py-2.5 rounded text-sm dynamic-title hover:bg-[#588157] hover:text-white transition-colors">
                <svg class="w-5 h-5 min-w-[1.25rem] fill-current" viewBox="0 0 24 24"><path d="M12 2c5.52 0 10 4.48 10 10s-4.48 10-10 10S2 17.52 2 12 6.48 2 12 2zm0 18c4.42 0 8-3.58 8-8s-3.58-8-8-8v16z"/></svg>
                <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap font-subtitulos font-bold uppercase text-sm">TEMA CLARO / OSCURO</span>
            </button>

            @auth
                <a href="{{ route('dashboard') }}" class="w-full flex items-center gap-4 px-2.5 py-3 rounded text-sm font-bold bg-[#a3b18a] text-[#344e41] hover:bg-[#dad7cd] transition-colors uppercase">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8v-10h-8v10zm0-18v6h8V3h-8z"/></svg>
                    <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap font-bold uppercase text-sm">IR A MI WORKBENCH</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="w-full flex items-center gap-4 px-2.5 py-3 rounded text-sm font-bold bg-[#a3b18a] text-[#344e41] hover:bg-[#dad7cd] transition-colors uppercase">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                    <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap font-bold uppercase text-sm">ACCESO SISTEMA</span>
                </a>
            @endauth
        </div>
    </aside>

    <!-- BANNER SUPERIOR TIPO PORTAL COMERCIAL (ESTILO WALMART EN VERDE SOPORTEC) -->
    <header class="w-full bg-[#344e41] border-b border-[#588157] text-[#dad7cd] shadow-lg sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 md:px-10 py-2.5 flex flex-wrap xl:flex-nowrap items-center justify-between gap-3">
            
            <!-- 1. Logo + Píldora de Modalidad/Taller (estilo "¿Cómo quieres tus artículos?") -->
            <div class="w-full lg:w-auto flex items-center justify-between lg:justify-start gap-2 sm:gap-3">
                <a href="#" class="flex items-center gap-2 group">
                    <div class="w-9 h-9 rounded-full bg-[#588157] text-white font-titulos font-bold flex items-center justify-center text-base shadow border border-[#a3b18a]/50">
                        SF
                    </div>
                    <div class="hidden sm:block leading-tight">
                        <div class="font-titulos font-bold text-white text-sm tracking-wide">TECNOFIX</div>
                        <div class="font-mono text-[10px] text-[#a3b18a] uppercase">SOPORTEC</div>
                    </div>
                </a>

                <!-- Píldora verde redondeada estilo Walmart -->
                <a href="https://www.google.com/maps/search/?api=1&query=Carretera+Federal+los+Reyes+-+Texcoco+14.200+San+Miguel+Coatlinchan%2C+56250+Texcoco+de+Mora%2C+Mex." target="_blank" rel="noopener noreferrer" title="Ver ubicación en Google Maps" class="flex-1 lg:flex-initial min-w-0 flex items-center gap-2 bg-[#588157] hover:bg-[#3a5a40] text-white px-3 py-1.5 rounded-full transition-colors border border-[#a3b18a]/40 shadow-sm">
                    <div class="w-7 h-7 rounded-full bg-[#344e41] flex items-center justify-center text-[#a3b18a] shrink-0">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                    </div>
                    <div class="leading-tight text-left">
                        <div class="text-xs font-bold text-white flex items-center gap-1">
                            <span>¿Cómo entregamos tu equipo?</span>
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
                        </div>
                        <div class="text-[11px] text-[#dad7cd] truncate max-w-[165px] sm:max-w-[200px] xl:max-w-[230px]">
                            Carr. Fed. Los Reyes - Texcoco Km 14.2 • Coatlinchán
                        </div>
                    </div>
                </a>
            </div>

            <!-- 2. Barra Central Limpia y Espaciada -->
            <nav class="order-3 lg:order-2 w-full lg:w-auto lg:flex-1 flex flex-wrap justify-center">
                <div class="w-full sm:w-auto flex items-center justify-center gap-3 sm:gap-5 xl:gap-8 bg-[#1d2e26]/90 rounded-full px-3 sm:px-5 xl:px-6 py-2 border border-[#588157] shadow-inner">
                    <a href="#especialidades" class="text-xs font-subtitulos font-bold uppercase tracking-wider text-white hover:text-[#a3b18a] transition-colors whitespace-nowrap">Servicios</a>
                    <a href="#taller" class="text-xs font-subtitulos font-bold uppercase tracking-wider text-white hover:text-[#a3b18a] transition-colors whitespace-nowrap">Etapas</a>
                    <a href="#info-taller" class="text-xs font-subtitulos font-bold uppercase tracking-wider text-white hover:text-[#a3b18a] transition-colors whitespace-nowrap">Horarios y Garantías</a>
                </div>
            </nav>

            <!-- 3. Accesos Rápidos a la Derecha -->
            <div class="order-2 lg:order-3 w-full lg:w-auto flex items-center justify-between lg:justify-end gap-3 sm:gap-4 pt-1 lg:pt-0 px-1 lg:px-0">
                <!-- Botón Modo Claro / Oscuro (SVG) -->
                <button type="button" onclick="toggleTheme()" class="order-2 lg:order-1 flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#1d2e26]/90 hover:bg-[#588157] border border-[#588157] text-[#dad7cd] hover:text-white text-xs font-bold transition-colors cursor-pointer shrink-0" aria-label="Cambiar tema claro u oscuro">
                    <!-- Icono Sol (visible en modo oscuro para cambiar a claro) -->
                    <svg id="theme-icon-sun" class="w-4 h-4 text-[#a3b18a] fill-none stroke-current" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"></circle>
                        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
                    </svg>
                    <!-- Icono Luna (visible en modo claro para cambiar a oscuro) -->
                    <svg id="theme-icon-moon" class="w-4 h-4 text-[#a3b18a] fill-none stroke-current hidden" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                    </svg>
                    <span id="theme-label" class="whitespace-nowrap">Claro</span>
                </button>


                <!-- Iniciar Sesión / Cuenta -->
                @auth
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 hover:bg-[#588157]/30 px-2.5 py-1.5 rounded-full transition-colors shrink-0 whitespace-nowrap">
                        <svg class="w-5 h-5 fill-current text-[#a3b18a]" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        <div class="leading-tight text-left">
                            <div class="text-[11px] text-[#dad7cd]">Bienvenido</div>
                            <div class="text-xs font-bold text-white">Mi Panel</div>
                        </div>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-2 hover:bg-[#588157]/30 px-2.5 py-1.5 rounded-full transition-colors shrink-0 whitespace-nowrap">
                        <svg class="w-5 h-5 fill-current text-[#a3b18a]" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        <div class="leading-tight text-left">
                            <div class="text-[11px] text-[#dad7cd]">Iniciar sesión</div>
                            <div class="text-xs font-bold text-white">Cuenta</div>
                        </div>
                    </a>
                @endauth

            </div>
        </div>
    </header>

    <!-- CONTENEDOR PRINCIPAL AUTOCENTRADO CON MAX-WIDTH -->
    <main class="w-full max-w-7xl mx-auto p-6 md:p-10 space-y-12">

        <!-- HERO SECTION CON ESTRUCTURA ASIMÉTRICA TIPO STITCH -->
        <section class="relative dynamic-card tech-grid-bg border border-[#588157] rounded-lg shadow-2xl overflow-hidden">
            <div class="px-6 md:px-10 py-3.5 dynamic-box border-x-0 border-t-0 border-b border-[#588157]/70 flex flex-wrap items-center justify-between gap-2 text-xs font-mono">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 bg-[#588157] animate-ping rounded-full"></span>
                    <span class="font-bold tracking-widest uppercase dynamic-title font-subtitulos">PORTAL DE ATENCIÓN AL CLIENTE</span>
                </div>
                <div class="flex items-center gap-4 dynamic-muted">
                    <span>// ATENCIÓN PERSONALIZADA</span>
                    <span class="hidden sm:inline">// GARANTÍA EN CADA SERVICIO</span>
                </div>
            </div>

            <div class="p-6 md:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <!-- Columna Izquierda (7 cols) -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 dynamic-box rounded-md shadow-sm">
                        <span class="w-2 h-2 bg-[#a3b18a] animate-ping rounded-full"></span>
                        <span class="font-bold tracking-wider uppercase text-xs sm:text-sm font-subtitulos dynamic-muted">
                            REVISIÓN Y DIAGNÓSTICO SIN COSTO ($0)
                        </span>
                    </div>

                    <h1 class="font-titulos font-bold tracking-tight dynamic-title uppercase text-3xl sm:text-2xl sm:text-4xl lg:text-5xl break-words lg:text-[2.65rem] leading-[1.15]">
                        Reparación Profesional y Confiable para tus Computadoras y Equipos.
                    </h1>

                    <p class="text-base sm:text-lg leading-relaxed opacity-95 max-w-2xl">
                        En TecnoFix Solutions (SoporTec) cuidamos tu equipo como si fuera nuestro. Revisamos tu computadora sin costo, te explicamos el problema con claridad y te damos un presupuesto justo antes de realizar cualquier reparación.
                    </p>

                    <div class="pt-2 flex flex-wrap items-center gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-6 py-3.5 bg-[#588157] text-white font-bold text-sm uppercase tracking-wider rounded border border-[#588157] hover:bg-[#a3b18a] hover:text-[#344e41] transition-all shadow-lg flex items-center gap-2.5">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8v-10h-8v10zm0-18v6h8V3h-8z"/></svg>
                                <span>Ir a Mi Panel de Seguimiento</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-6 py-3.5 bg-[#588157] text-white font-bold text-sm uppercase tracking-wider rounded border border-[#588157] hover:bg-[#a3b18a] hover:text-[#344e41] transition-all shadow-lg flex items-center gap-2.5">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                                <span>Iniciar Sesión en el Sistema</span>
                            </a>
                        @endauth

                        <a href="#taller" class="px-6 py-3.5 dynamic-box font-bold text-sm uppercase tracking-wider rounded hover:border-[#a3b18a] transition-all flex items-center gap-2">
                            <span>Ver Cómo Funciona</span>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Columna Derecha (5 cols): Panel Compromisos del Taller -->
                <div class="lg:col-span-5">
                    <div class="dynamic-box p-6 rounded-lg shadow-xl space-y-5">
                        <div class="flex items-center justify-between border-b border-[#588157]/50 pb-3">
                            <span class="font-subtitulos font-bold uppercase text-xs tracking-wider dynamic-muted">COMPROMISOS DEL TALLER</span>
                            <span class="px-2 py-0.5 bg-[#588157]/20 border border-[#588157] text-[#a3b18a] font-mono text-xs rounded font-bold">100% TRANSPARENTE</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3.5">
                            <div class="dynamic-card p-3.5 rounded border border-[#588157]/60">
                                <div class="text-xs font-mono dynamic-muted uppercase">Diagnóstico</div>
                                <div class="text-2xl font-titulos font-bold dynamic-title mt-0.5">$0.00 MXN</div>
                                <div class="text-xs opacity-80 mt-1">Sin compromiso</div>
                            </div>

                            <div class="dynamic-card p-3.5 rounded border border-[#588157]/60">
                                <div class="text-xs font-mono dynamic-muted uppercase">Tiempo Respuesta</div>
                                <div class="text-2xl font-titulos font-bold dynamic-title mt-0.5">24 - 48 hrs</div>
                                <div class="text-xs opacity-80 mt-1">Revisión garantizada</div>
                            </div>

                            <div class="dynamic-card p-3.5 rounded border border-[#588157]/60">
                                <div class="text-xs font-mono dynamic-muted uppercase">Garantía Escrita</div>
                                <div class="text-2xl font-titulos font-bold dynamic-title mt-0.5">90 Días</div>
                                <div class="text-xs opacity-80 mt-1">En cada reparación</div>
                            </div>

                            <div class="dynamic-card p-3.5 rounded border border-[#588157]/60">
                                <div class="text-xs font-mono dynamic-muted uppercase">Fidelidad</div>
                                <div class="text-2xl font-titulos font-bold dynamic-title mt-0.5">15% DESC.</div>
                                <div class="text-xs opacity-80 mt-1">A partir del 6º equipo</div>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-[#588157]/40 flex items-center justify-between text-xs font-mono">
                            <span class="dynamic-muted">SEGUIMIENTO DIGITAL</span>
                            <span class="dynamic-title font-bold">EN TIEMPO REAL</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVICIOS Y SOLUCIONES PARA EL CLIENTE (TARJETAS INTERACTIVAS CON DESPLIEGUE AL CLIC) -->
        <section id="especialidades" class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 border-b border-[#588157] pb-3.5">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded bg-[#588157]/20 border border-[#588157] flex items-center justify-center text-[#588157]">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M9 3v2H7c-1.1 0-2 .9-2 2v2H3v2h2v2H3v2h2v2c0 1.1.9 2 2 2h2v2h2v-2h2v2h2v-2h2c1.1 0 2-.9 2-2v-2h2v-2h-2v-2h2V9h-2V7c0-1.1-.9-2-2-2h-2V3h-2v2h-2V3H9zm8 14H7V7h10v10zm-8-8h6v6H9V9z"/></svg>
                    </div>
                    <div>
                        <h2 class="font-titulos font-bold dynamic-title uppercase text-2xl leading-none">¿Cómo Podemos Ayudarte?</h2>
                        <p class="text-xs font-mono dynamic-muted mt-1">HAZ CLIC EN UNA TARJETA PARA DESPLEGAR SU DESCRIPCIÓN</p>
                    </div>
                </div>
                <span class="px-3 py-1 dynamic-box rounded text-xs font-mono font-bold dynamic-muted">4 ÁREAS DE ATENCIÓN</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 items-start">
                
                <!-- Tarjeta 01 -->
                <div id="srv-card-0" onclick="toggleServiceCard(this)" class="service-card dynamic-card p-6 border border-[#588157]/70 hover:border-[#a3b18a] hover:-translate-y-1 transition-all duration-300 rounded-lg shadow-lg cursor-pointer select-none">
                    <div class="flex items-center justify-between border-b border-[#588157]/30 pb-3">
                        <span class="px-2.5 py-1 bg-[#588157]/20 border border-[#588157] text-[#a3b18a] font-mono text-xs uppercase rounded font-bold">REPARACIÓN DE FALLAS</span>
                        <span class="font-mono text-xs dynamic-muted font-bold">01</span>
                    </div>

                    <div class="pt-5 pb-2 flex flex-col items-center text-center space-y-3">
                        <div class="w-14 h-14 rounded-2xl bg-[#588157]/20 border border-[#588157] flex items-center justify-center text-[#a3b18a] shadow-inner">
                            <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24"><path d="M17 17H7V7h10v10zm-8-8v6h6V9H9zm12 2v2h-2v2h2v2h-2v2c0 1.1-.9 2-2 2h-2v2h-2v-2h-2v2H9v-2H7c-1.1 0-2-.9-2-2v-2H3v-2h2v-2H3V9h2V7c-1.1.9-2 2-2h2V3h2v2h2V3h2v2h2c1.1 0 2 .9 2 2v2h2v2h-2z"/></svg>
                        </div>
                        <h3 class="font-titulos dynamic-title font-bold text-lg uppercase">Equipos que no Encienden</h3>
                        <div class="inline-flex items-center gap-1.5 text-xs font-mono dynamic-muted pt-1">
                            <span class="toggle-label">VER DETALLES</span>
                            <svg class="chevron-icon w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
                        </div>
                    </div>

                    <div class="service-details">
                        <p class="text-sm leading-relaxed opacity-90 pt-2 border-t border-[#588157]/30">
                            Reparamos tarjetas madre, puertos de carga, pantallas y fallas eléctricas sin obligarte a comprar un equipo nuevo.
                        </p>
                        <div class="mt-4 pt-3 border-t border-[#588157]/40 flex justify-between items-center font-mono text-xs dynamic-muted">
                            <span>REPARACIÓN SEGURA</span>
                            <span class="font-bold text-[#a3b18a]">PIEZAS VERIFICADAS</span>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 02 -->
                <div id="srv-card-1" onclick="toggleServiceCard(this)" class="service-card dynamic-card p-6 border border-[#588157]/70 hover:border-[#a3b18a] hover:-translate-y-1 transition-all duration-300 rounded-lg shadow-lg cursor-pointer select-none">
                    <div class="flex items-center justify-between border-b border-[#588157]/30 pb-3">
                        <span class="px-2.5 py-1 bg-[#588157]/20 border border-[#588157] text-[#a3b18a] font-mono text-xs uppercase rounded font-bold">NEGOCIOS Y OFICINAS</span>
                        <span class="font-mono text-xs dynamic-muted font-bold">02</span>
                    </div>

                    <div class="pt-5 pb-2 flex flex-col items-center text-center space-y-3">
                        <div class="w-14 h-14 rounded-2xl bg-[#588157]/20 border border-[#588157] flex items-center justify-center text-[#a3b18a] shadow-inner">
                            <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24"><path d="M4 1h16c1.1 0 2 .9 2 2v4c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V3c0-1.1.9-2 2-2zm0 8h16c1.1 0 2 .9 2 2v4c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2v-4c0-1.1.9-2 2-2zm0 8h16c1.1 0 2 .9 2 2v2c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2v-2c0-1.1.9-2 2-2zM6 4v2h2V4H6zm0 8v2h2v-2H6zm0 8v1h2v-1H6z"/></svg>
                        </div>
                        <h3 class="font-titulos dynamic-title font-bold text-lg uppercase">Computadoras de Trabajo</h3>
                        <div class="inline-flex items-center gap-1.5 text-xs font-mono dynamic-muted pt-1">
                            <span class="toggle-label">VER DETALLES</span>
                            <svg class="chevron-icon w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
                        </div>
                    </div>

                    <div class="service-details">
                        <p class="text-sm leading-relaxed opacity-90 pt-2 border-t border-[#588157]/30">
                            Atención prioritaria para laptops, computadoras de escritorio y servidores de oficina para que tu negocio no se detenga.
                        </p>
                        <div class="mt-4 pt-3 border-t border-[#588157]/40 flex justify-between items-center font-mono text-xs dynamic-muted">
                            <span>ATENCIÓN RÁPIDA</span>
                            <span class="font-bold text-[#a3b18a]">USO EMPRESARIAL</span>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 03 -->
                <div id="srv-card-2" onclick="toggleServiceCard(this)" class="service-card dynamic-card p-6 border border-[#588157]/70 hover:border-[#a3b18a] hover:-translate-y-1 transition-all duration-300 rounded-lg shadow-lg cursor-pointer select-none">
                    <div class="flex items-center justify-between border-b border-[#588157]/30 pb-3">
                        <span class="px-2.5 py-1 bg-[#588157]/20 border border-[#588157] text-[#a3b18a] font-mono text-xs uppercase rounded font-bold">TUS ARCHIVOS A SALVO</span>
                        <span class="font-mono text-xs dynamic-muted font-bold">03</span>
                    </div>

                    <div class="pt-5 pb-2 flex flex-col items-center text-center space-y-3">
                        <div class="w-14 h-14 rounded-2xl bg-[#588157]/20 border border-[#588157] flex items-center justify-center text-[#a3b18a] shadow-inner">
                            <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24"><path d="M12 3C7.58 3 4 4.79 4 7v10c0 2.21 3.58 4 8 4s8-1.79 8-4V7c0-2.21-3.58-4-8-4zm0 2c3.87 0 6 1.5 6 2s-2.13 2-6 2-6-1.5-6-2 2.13-2 6-2zm0 14c-3.87 0-6-1.5-6-2v-2.23c1.61.78 3.72 1.23 6 1.23s4.39-.45 6-1.23V17c0 .5-2.13 2-6 2zm0-5c-3.87 0-6-1.5-6-2V9.77C7.61 10.55 9.72 11 12 11s4.39-.45 6-1.23V12c0 .5-2.13 2-6 2z"/></svg>
                        </div>
                        <h3 class="font-titulos dynamic-title font-bold text-lg uppercase">Respaldo y Rescate de Datos</h3>
                        <div class="inline-flex items-center gap-1.5 text-xs font-mono dynamic-muted pt-1">
                            <span class="toggle-label">VER DETALLES</span>
                            <svg class="chevron-icon w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
                        </div>
                    </div>

                    <div class="service-details">
                        <p class="text-sm leading-relaxed opacity-90 pt-2 border-t border-[#588157]/30">
                            Recuperamos tus documentos, fotos y programas de discos dañados o equipos lentos con total privacidad y cuidado.
                        </p>
                        <div class="mt-4 pt-3 border-t border-[#588157]/40 flex justify-between items-center font-mono text-xs dynamic-muted">
                            <span>100% CONFIDENCIAL</span>
                            <span class="font-bold text-[#a3b18a]">RESPALDO SEGURO</span>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 04 -->
                <div id="srv-card-3" onclick="toggleServiceCard(this)" class="service-card dynamic-card p-6 border border-[#588157]/70 hover:border-[#a3b18a] hover:-translate-y-1 transition-all duration-300 rounded-lg shadow-lg cursor-pointer select-none">
                    <div class="flex items-center justify-between border-b border-[#588157]/30 pb-3">
                        <span class="px-2.5 py-1 bg-[#588157]/20 border border-[#588157] text-[#a3b18a] font-mono text-xs uppercase rounded font-bold">MANTENIMIENTO</span>
                        <span class="font-mono text-xs dynamic-muted font-bold">04</span>
                    </div>

                    <div class="pt-5 pb-2 flex flex-col items-center text-center space-y-3">
                        <div class="w-14 h-14 rounded-2xl bg-[#588157]/20 border border-[#588157] flex items-center justify-center text-[#a3b18a] shadow-inner">
                            <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24"><path d="M15 13V5c0-1.66-1.34-3-3-3S9 3.34 9 5v8c-1.21.91-2 2.37-2 4 0 2.76 2.24 5 5 5s5-2.24 5-5c0-1.63-.79-3.09-2-4zm-4-8c0-.55.45-1 1-1s1 .45 1 1h-1v1h1v2h-1v1h1v2h-2V5z"/></svg>
                        </div>
                        <h3 class="font-titulos dynamic-title font-bold text-lg uppercase">Limpieza y Mayor Velocidad</h3>
                        <div class="inline-flex items-center gap-1.5 text-xs font-mono dynamic-muted pt-1">
                            <span class="toggle-label">VER DETALLES</span>
                            <svg class="chevron-icon w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
                        </div>
                    </div>

                    <div class="service-details">
                        <p class="text-sm leading-relaxed opacity-90 pt-2 border-t border-[#588157]/30">
                            Eliminamos el sobrecalentamiento y el ruido del ventilador, dejando tu computadora más rápida, fresca y lista para usarse.
                        </p>
                        <div class="mt-4 pt-3 border-t border-[#588157]/40 flex justify-between items-center font-mono text-xs dynamic-muted">
                            <span>PRUEBA COMPLETA</span>
                            <span class="font-bold text-[#a3b18a]">LISTO PARA USAR</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- FRANJA DE MARCAS Y TRANSPARENCIA -->
            <div class="dynamic-box p-4 rounded-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-4 text-xs sm:text-sm font-mono shadow">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#a3b18a] shrink-0"></span>
                    <span class="dynamic-title font-bold uppercase">ATENDEMOS TODAS LAS MARCAS:</span>
                    <span class="opacity-90">HP • Dell • Lenovo • Apple MacBook • ASUS • Acer • MSI y equipos armados</span>
                </div>
                <span class="px-3 py-1 bg-[#588157]/20 border border-[#588157] text-[#a3b18a] rounded font-bold shrink-0">
                    AVANCE EN TIEMPO REAL DESDE TU CUENTA
                </span>
            </div>
        </section>

        <!-- SECCIÓN INTERACTIVA: ¿CÓMO FUNCIONA NUESTRO SERVICIO? -->
        <section id="taller" class="dynamic-card rounded-2xl p-6 md:p-10 shadow-xl border border-[#588157]/60 space-y-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-[#588157]/40 pb-5">
                <div>
                    <span class="text-xs font-mono uppercase tracking-widest dynamic-muted font-bold">TRAZABILIDAD PASO A PASO</span>
                    <h2 class="font-titulos font-bold dynamic-title text-2xl sm:text-3xl uppercase mt-1">¿Cómo Funciona Nuestro Servicio?</h2>
                </div>
                <div class="text-xs font-mono dynamic-muted">Selecciona cada etapa para ver los detalles</div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5" id="step-tabs">
                <button onclick="selectStep(0)" class="step-btn p-3.5 rounded-xl text-left border border-[#588157] bg-[#588157] text-white transition-all cursor-pointer">
                    <div class="text-[11px] font-mono opacity-90">ETAPA 01</div>
                    <div class="font-titulos font-bold text-sm uppercase mt-0.5">INGRESO</div>
                </button>
                <button onclick="selectStep(1)" class="step-btn p-3.5 rounded-xl text-left border border-[#588157]/50 dynamic-box hover:border-[#a3b18a] transition-all cursor-pointer">
                    <div class="text-[11px] font-mono dynamic-muted">ETAPA 02</div>
                    <div class="font-titulos font-bold text-sm uppercase dynamic-title mt-0.5">DIAGNÓSTICO $0</div>
                </button>
                <button onclick="selectStep(2)" class="step-btn p-3.5 rounded-xl text-left border border-[#588157]/50 dynamic-box hover:border-[#a3b18a] transition-all cursor-pointer">
                    <div class="text-[11px] font-mono dynamic-muted">ETAPA 03</div>
                    <div class="font-titulos font-bold text-sm uppercase dynamic-title mt-0.5">COTIZACIÓN</div>
                </button>
                <button onclick="selectStep(3)" class="step-btn p-3.5 rounded-xl text-left border border-[#588157]/50 dynamic-box hover:border-[#a3b18a] transition-all cursor-pointer">
                    <div class="text-[11px] font-mono dynamic-muted">ETAPA 04</div>
                    <div class="font-titulos font-bold text-sm uppercase dynamic-title mt-0.5">REPARACIÓN</div>
                </button>
                <button onclick="selectStep(4)" class="step-btn col-span-2 sm:col-span-1 p-3.5 rounded-xl text-left border border-[#588157]/50 dynamic-box hover:border-[#a3b18a] transition-all cursor-pointer">
                    <div class="text-[11px] font-mono dynamic-muted">ETAPA 05</div>
                    <div class="font-titulos font-bold text-sm uppercase dynamic-title mt-0.5">ENTREGA</div>
                </button>
            </div>

            <div class="dynamic-box rounded-xl p-6 md:p-8 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-8 space-y-2.5">
                    <span id="step-badge" class="inline-block px-3 py-1 rounded bg-[#588157]/25 text-[#a3b18a] font-mono text-xs font-bold">FASE 01 • RECEPCIÓN EN TALLER</span>
                    <h3 id="step-title" class="font-titulos font-bold text-2xl dynamic-title uppercase">Ingreso & Registro Fotográfico</h3>
                    <p id="step-desc" class="text-sm sm:text-base leading-relaxed opacity-90">
                        Recepción formal, revisión física de tu equipo, registro con fotografías y entrega de tu comprobante de recepción con folio único de rastreo.
                    </p>
                </div>
                <div class="md:col-span-4 dynamic-card rounded-lg p-5 border border-[#588157]/50 space-y-1.5">
                    <div class="text-xs font-mono dynamic-muted uppercase">ENTREGABLE AL CLIENTE</div>
                    <div id="step-deliverable" class="font-subtitulos font-bold text-sm dynamic-title">Comprobante PDF de Recepción y Folio Único</div>
                </div>
            </div>
        </section>

        <!-- BLOQUE INFERIOR DE 3 COLUMNAS ESTILO STITCH: HORARIOS | UBICACIÓN | POLÍTICAS -->
        <section id="info-taller" class="scroll-mt-24 grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- COLUMNA 1: HORARIOS DE ATENCIÓN -->
            <div class="dynamic-card p-6 border border-[#588157]/70 rounded-lg shadow-lg flex flex-col justify-between space-y-5">
                <div class="space-y-4">
                    <div class="flex items-center gap-2.5 border-b border-[#588157]/40 pb-3">
                        <svg class="w-6 h-6 fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
                        <h3 class="font-titulos font-bold dynamic-title uppercase text-lg">Horarios de Atención</h3>
                    </div>

                    <ul class="text-xs font-mono space-y-3">
                        <li class="flex justify-between items-center border-b border-[#588157]/30 pb-2">
                            <span class="opacity-90">Lunes a Viernes:</span> 
                            <span class="dynamic-title font-bold">08:00 - 19:00 hrs</span>
                        </li>
                        <li class="flex justify-between items-center border-b border-[#588157]/30 pb-2">
                            <span class="opacity-90">Sábados:</span> 
                            <span class="dynamic-title font-bold">09:00 - 15:00 hrs</span>
                        </li>
                        <li class="flex justify-between items-center border-b border-[#588157]/30 pb-2">
                            <span class="opacity-90">Portal Web:</span> 
                            <span class="text-[#a3b18a] font-bold">24/7 EN LÍNEA</span>
                        </li>
                        <li class="flex justify-between items-center pt-1">
                            <span class="dynamic-muted font-bold">Diagnóstico:</span> 
                            <span class="dynamic-title font-bold">24 a 48 Horas</span>
                        </li>
                    </ul>
                </div>

                <div class="dynamic-box p-3.5 font-mono text-xs rounded leading-relaxed">
                    Consulta el estatus de tu reparación y aprueba cotizaciones en cualquier momento desde tu cuenta.
                </div>
            </div>

            <!-- COLUMNA 2: UBICACIÓN DE LABORATORIO -->
            <div class="dynamic-card p-6 border border-[#588157]/70 rounded-lg shadow-lg flex flex-col justify-between space-y-5">
                <div class="space-y-4">
                    <div class="flex items-center gap-2.5 border-b border-[#588157]/40 pb-3">
                        <svg class="w-6 h-6 fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                        <h3 class="font-titulos font-bold dynamic-title uppercase text-lg">Ubicación de Laboratorio</h3>
                    </div>

                    <div class="space-y-1 text-sm">
                        <div class="font-bold dynamic-title">TecnoFix Solutions — Lab Central</div>
                        <p class="opacity-90">Carretera Federal Los Reyes - Texcoco 14.200, San Miguel Coatlinchán, 56250 Texcoco de Mora, Méx.</p>
                        <p class="font-mono text-xs dynamic-muted pt-1">Tel: +52 (55) 8920-8324 • soporte@tecnofix.local</p>
                    </div>
                </div>

                <a href="https://www.google.com/maps/search/?api=1&query=Carretera+Federal+los+Reyes+-+Texcoco+14.200+San+Miguel+Coatlinchan%2C+56250+Texcoco+de+Mora%2C+Mex." target="_blank" rel="noopener noreferrer" class="group/map dynamic-box tech-grid-bg p-5 rounded-lg flex flex-col items-center justify-center text-center space-y-2 min-h-[125px] hover:border-[#a3b18a] hover:bg-[#588157]/20 transition-all cursor-pointer shadow-sm">
                    <div class="w-10 h-10 rounded-full bg-[#588157]/25 border border-[#588157] group-hover/map:bg-[#588157] group-hover/map:text-white flex items-center justify-center text-[#a3b18a] transition-colors">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                    </div>
                    <div class="font-mono text-xs font-bold dynamic-title uppercase">RECEPCIÓN Y ENTREGA EN VENTANILLA</div>
                    <div class="font-mono text-[11px] dynamic-muted">SAN MIGUEL COATLINCHÁN • TEXCOCO, MÉX.</div>
                    <div class="inline-flex items-center gap-1 pt-1 text-[11px] font-mono font-bold text-[#a3b18a] group-hover/map:underline">
                        <span>ABRIR EN GOOGLE MAPS</span>
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19 19H5V5h7V3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2v-7h-2v7zM14 3v2h3.59l-9.83 9.83 1.41 1.41L19 6.41V10h2V3h-7z"/></svg>
                    </div>
                </a>
            </div>

            <!-- COLUMNA 3: POLÍTICAS Y PROGRAMA DE FIDELIDAD -->
            <div class="dynamic-card p-6 border border-[#588157]/70 rounded-lg shadow-lg flex flex-col justify-between space-y-4">
                <div class="flex items-center gap-2.5 border-b border-[#588157]/40 pb-3">
                    <svg class="w-6 h-6 fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                    <h3 class="font-titulos font-bold dynamic-title uppercase text-lg">Políticas del Taller</h3>
                </div>

                <div class="dynamic-box p-4 rounded-lg border-l-4 border-l-[#a3b18a] space-y-1.5">
                    <div class="font-subtitulos font-bold text-xs uppercase tracking-wider text-[#a3b18a]">
                        DESCUENTO DE FIDELIDAD: 15%
                    </div>
                    <p class="text-xs leading-relaxed opacity-95">
                        El sistema detecta automáticamente el historial de su cuenta. Después de <strong class="dynamic-title">5 reparaciones completadas</strong>, se aplica un <strong class="dynamic-title">15% de descuento</strong> automático a partir de la 6.ª orden de servicio.
                    </p>
                </div>

                <div class="space-y-2.5 text-xs">
                    <div class="border-b border-[#588157]/30 pb-2">
                        <div class="font-subtitulos font-bold uppercase dynamic-title">DIAGNÓSTICO SIN COSTO</div>
                        <p class="opacity-85 mt-0.5">Revisión técnica y presupuesto digital transparente antes de cualquier intervención.</p>
                    </div>
                    <div>
                        <div class="font-subtitulos font-bold uppercase dynamic-title">GARANTÍA ESCRITA DE 90 DÍAS</div>
                        <p class="opacity-85 mt-0.5">Cobertura oficial en mano de obra y refacciones verificadas por almacén.</p>
                    </div>
                </div>
            </div>

        </section>

    </main>

    <!-- FOOTER INFERIOR CENTRADO (SIN INFORMACIÓN REPETIDA) -->
    <footer class="w-full dynamic-footer border-t pt-10 pb-6 px-6 md:px-12 text-xs mt-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 pb-8 border-b border-[#588157]">
            
            <div class="space-y-3">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 bg-[#588157] text-white font-bold flex items-center justify-center rounded text-sm">
                        SF
                    </div>
                    <span class="font-bold dynamic-title font-titulos text-sm">TECNOFIX SOLUTIONS</span>
                </div>
                <p class="dynamic-title text-[13px] leading-relaxed">
                    Plataforma integral SoporTec para el diagnóstico, reparación, control de refacciones y gestión del ciclo de vida de hardware informático.
                </p>
                <div class="text-xs font-mono font-bold dynamic-muted">
                    ARQUITECTURA DE SOPORTE TÉCNICO CERTIFICADO
                </div>
            </div>

            <div class="space-y-3">
                <h4 class="font-bold dynamic-title uppercase font-subtitulos tracking-wider">HERRAMIENTAS DEL PORTAL</h4>
                <ul class="space-y-1.5 text-[13px] dynamic-title list-disc list-inside">
                    <li>Consulta de estatus y bitácora fotográfica en vivo.</li>
                    <li>Aprobación o rechazo digital de presupuestos.</li>
                    <li>Descarga de comprobantes de recepción y entrega en PDF.</li>
                    <li>Historial completo de servicios vinculados a tu cuenta.</li>
                </ul>
            </div>

            <div class="space-y-3">
                <h4 class="font-bold dynamic-title uppercase font-subtitulos tracking-wider">EQUIPOS COMPATIBLES</h4>
                <ul class="space-y-1.5 text-[13px] dynamic-title list-disc list-inside">
                    <li>Laptops empresariales, ultrabooks y estaciones móviles.</li>
                    <li>Equipos de escritorio, workstations y servidores locales.</li>
                    <li>Componentes internos, almacenamiento SSD/NVMe y fuentes.</li>
                    <li>Mantenimiento preventivo y optimización térmica.</li>
                </ul>
            </div>

        </div>

        <div class="max-w-7xl mx-auto pt-4 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs font-mono dynamic-title">
            <div>
                © 2026 TecnoFix Solutions. Todos los derechos reservados. SoporTec Architecture
            </div>
            <div class="dynamic-muted">
                PORTAL PÚBLICO DE ATENCIÓN AL CLIENTE
            </div>
        </div>
    </footer>

    <!-- SCRIPTS DE TEMA, BUSCADOR DE PORTAL, TARJETAS DESPLEGABLES Y ETAPAS -->
    <script>
        function toggleTheme() {
            document.documentElement.classList.toggle('light-mode');
            const isLight = document.documentElement.classList.contains('light-mode');
            localStorage.setItem('theme', isLight ? 'light' : 'dark');
        }

        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.add('light-mode');
        }

        // 1. Buscador rápido de la barra superior estilo Walmart
        function handleQuickSearch(e) {
            e.preventDefault();
            const q = document.getElementById('portal-search-input').value.toLowerCase().trim();
            const targetSection = document.getElementById('especialidades');
            if (targetSection) {
                targetSection.scrollIntoView({ behavior: 'smooth' });
            }

            if (!q) return;

            let matchIndex = -1;
            if (q.includes('enciende') || q.includes('pantalla') || q.includes('carga') || q.includes('placa') || q.includes('falla')) {
                matchIndex = 0;
            } else if (q.includes('trabajo') || q.includes('oficina') || q.includes('negocio') || q.includes('servidor')) {
                matchIndex = 1;
            } else if (q.includes('dato') || q.includes('respaldo') || q.includes('rescate') || q.includes('archivo') || q.includes('disco')) {
                matchIndex = 2;
            } else if (q.includes('limpieza') || q.includes('velocidad') || q.includes('lenta') || q.includes('calienta') || q.includes('mantenimiento')) {
                matchIndex = 3;
            }

            if (matchIndex !== -1) {
                const card = document.getElementById('srv-card-' + matchIndex);
                if (card && !card.classList.contains('is-open')) {
                    toggleServiceCard(card);
                }
            }
        }

        // 2. Despliegue de Tarjetas de Servicio al hacer clic
        function toggleServiceCard(card) {
            const isOpen = card.classList.contains('is-open');
            card.classList.toggle('is-open');
            const label = card.querySelector('.toggle-label');
            if (label) {
                label.textContent = isOpen ? 'VER DETALLES' : 'OCULTAR DETALLES';
            }
        }

        // 3. Etapas del Servicio
        const stepsData = [
            {
                badge: 'FASE 01 • RECEPCIÓN EN TALLER',
                title: 'Ingreso & Registro Fotográfico',
                desc: 'Recepción formal, revisión física de tu equipo, registro con fotografías y entrega de tu comprobante de recepción con folio único de rastreo.',
                deliverable: 'Comprobante PDF de Recepción y Folio Único'
            },
            {
                badge: 'FASE 02 • REVISIÓN TÉCNICA SIN COSTO',
                title: 'Diagnóstico Especializado ($0)',
                desc: 'Revisamos a fondo tu equipo en banco técnico para detectar la falla exacta, documentando el hallazgo con evidencia fotográfica sin ningún costo ni compromiso.',
                deliverable: 'Informe Técnico y Evidencia Fotográfica en Portal'
            },
            {
                badge: 'FASE 03 • AUTORIZACIÓN DEL CLIENTE',
                title: 'Cotización Digital Transparente',
                desc: 'Recibes el presupuesto detallado desglosando mano de obra y refacciones. Tú decides si apruebas la reparación o la cancelas desde tu cuenta.',
                deliverable: 'Presupuesto Desglosado con Aprobación en Línea'
            },
            {
                badge: 'FASE 04 • INTERVENCIÓN Y PRUEBAS',
                title: 'Reparación & Control de Calidad (QA)',
                desc: 'Tras aprobar y cubrir el anticipo del 50%, reparamos tu equipo con refacciones verificadas por almacén y realizamos pruebas completas de funcionamiento.',
                deliverable: 'Equipo Reparado y Validado en Banco Técnico'
            },
            {
                badge: 'FASE 05 • CIERRE Y GARANTÍA',
                title: 'Entrega Formal & Descuento Fidelidad',
                desc: 'Liquidación del saldo en recepción, emisión de comprobante PDF de entrega y activación de garantía de 90 días. A partir del 6.º equipo recibes 15% de descuento.',
                deliverable: 'Comprobante PDF de Entrega + Póliza de 90 Días'
            }
        ];

        function selectStep(index) {
            const btns = document.querySelectorAll('.step-btn');
            btns.forEach((btn, i) => {
                if (i === index) {
                    btn.classList.remove('dynamic-box', 'border-[#588157]/50');
                    btn.classList.add('bg-[#588157]', 'text-white', 'border-[#588157]');
                    btn.querySelectorAll('div').forEach(d => d.classList.remove('dynamic-muted', 'dynamic-title'));
                } else {
                    btn.classList.add('dynamic-box', 'border-[#588157]/50');
                    btn.classList.remove('bg-[#588157]', 'text-white', 'border-[#588157]');
                    btn.children[0].classList.add('dynamic-muted');
                    btn.children[1].classList.add('dynamic-title');
                }
            });

            document.getElementById('step-badge').textContent = stepsData[index].badge;
            document.getElementById('step-title').textContent = stepsData[index].title;
            document.getElementById('step-desc').textContent = stepsData[index].desc;
            document.getElementById('step-deliverable').textContent = stepsData[index].deliverable;
        }
    </script>
<script>
function syncThemeButton() {
    const isLight = document.documentElement.classList.contains('light-mode');
    const sun = document.getElementById('theme-icon-sun');
    const moon = document.getElementById('theme-icon-moon');
    const label = document.getElementById('theme-label');
    if (sun && moon) {
        sun.classList.toggle('hidden', isLight);
        moon.classList.toggle('hidden', !isLight);
    }
    if (label) {
        label.textContent = isLight ? 'Oscuro' : 'Claro';
    }
}
document.addEventListener('DOMContentLoaded', syncThemeButton);
const _origToggleTheme = window.toggleTheme;
window.toggleTheme = function () {
    if (typeof _origToggleTheme === 'function') {
        _origToggleTheme();
    } else {
        document.documentElement.classList.toggle('light-mode');
        try {
            localStorage.setItem('theme', document.documentElement.classList.contains('light-mode') ? 'light' : 'dark');
        } catch (e) {}
    }
    syncThemeButton();
};
</script>
</body>
</html>