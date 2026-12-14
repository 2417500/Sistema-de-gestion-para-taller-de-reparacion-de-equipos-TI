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
            --footer-bg: #16241d;
            --glow: rgba(163, 177, 138, 0.12);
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
            --footer-bg: #a3b18a;
            --glow: rgba(88, 129, 87, 0.08);
        }

        body {
            background-color: var(--bg-main) !important;
            color: var(--text-body) !important;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .hero-surface {
            background: radial-gradient(circle at top right, var(--glow), transparent 55%), var(--bg-card);
        }

        .dynamic-sidebar { background-color: var(--bg-sidebar) !important; border-color: var(--border-color) !important; }
        .dynamic-card { background-color: var(--bg-card) !important; border-color: var(--border-color) !important; color: var(--text-body) !important; }
        .dynamic-box { background-color: var(--bg-box) !important; border: 1px solid var(--border-color) !important; color: var(--text-title) !important; }
        .dynamic-title { color: var(--text-title) !important; }
        .dynamic-muted { color: var(--text-muted) !important; }
        .dynamic-footer { background-color: var(--footer-bg) !important; border-color: var(--border-color) !important; }
    </style>
</head>
<body class="min-h-screen pl-16 flex flex-col justify-between selection:bg-[#588157] selection:text-white">

    <!-- NAVBAR VERTICAL INTERACTIVO (FIJO A LA IZQUIERDA - INTACTO) -->
    <aside class="group dynamic-sidebar fixed left-0 top-0 h-full w-16 hover:w-64 border-r transition-all duration-300 ease-in-out z-50 flex flex-col justify-between p-3 overflow-hidden shadow-2xl">
        <div class="space-y-6">
            <div class="flex items-center gap-3 pb-3 border-b border-[#588157]">
                <div class="w-10 h-10 min-w-[2.5rem] bg-[#588157] text-[#dad7cd] font-bold flex items-center justify-center rounded text-sm shadow">
                    SF
                </div>
                <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                    <h1 class="text-sm font-bold dynamic-title leading-none font-titulos">TECNOFIX</h1>
                    <span class="text-xs dynamic-muted font-subtitulos uppercase tracking-wider">SOPORTEC</span>
                </div>
            </div>

            <div class="space-y-3 pt-1">
                <a href="#garantias" class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/60 bg-[#588157]/15 hover:bg-[#588157]/30 transition-colors">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[13px] font-bold dynamic-title uppercase font-subtitulos">Garantía Oficial</div>
                        <div class="text-xs dynamic-muted font-mono">90 Días Naturales</div>
                    </div>
                </a>

                <a href="#proceso" class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/60 bg-[#588157]/15 hover:bg-[#588157]/30 transition-colors">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[13px] font-bold dynamic-title uppercase font-subtitulos">Diagnóstico $0</div>
                        <div class="text-xs dynamic-muted font-mono">Lun-Vie 08:00 - 19:00</div>
                    </div>
                </a>

                <a href="#beneficios" class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/60 bg-[#588157]/15 hover:bg-[#588157]/30 transition-colors">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[13px] font-bold dynamic-title uppercase font-subtitulos">Fidelidad 15%</div>
                        <div class="text-xs dynamic-muted font-mono">A partir del 6º equipo</div>
                    </div>
                </a>

                <a href="#contacto" class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/60 bg-[#588157]/15 hover:bg-[#588157]/30 transition-colors">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[13px] font-bold dynamic-title uppercase font-subtitulos">Lab Central</div>
                        <div class="text-xs dynamic-muted font-mono">Av. Tecnológica 1024</div>
                    </div>
                </a>

                <a href="#contacto" class="flex items-center gap-3.5 px-2 py-2.5 rounded border border-[#588157]/60 bg-[#588157]/15 hover:bg-[#588157]/30 transition-colors">
                    <svg class="w-5 h-5 min-w-[1.25rem] fill-current text-[#588157]" viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                        <div class="text-[13px] font-bold dynamic-title uppercase font-subtitulos">Mesa de Control</div>
                        <div class="text-xs dynamic-muted font-mono">+52 (55) 8920-8324</div>
                    </div>
                </a>
            </div>
        </div>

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

    <!-- CONTENIDO PRINCIPAL -->
    <main class="w-full max-w-7xl mx-auto px-6 md:px-10 py-8 md:py-12 space-y-14">

        <!-- 1. HERO PRINCIPAL ESTILO APLICACIÓN MODERNA (SIN NAVBAR SUPERIOR) -->
        <section class="hero-surface rounded-2xl border border-[#588157]/60 shadow-2xl overflow-hidden">
            <div class="p-8 md:p-12 lg:p-14 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                
                <!-- Columna Izquierda: Propuesta de Valor -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#588157]/25 border border-[#588157] text-xs font-subtitulos font-bold uppercase tracking-wider dynamic-muted">
                            <span class="w-2 h-2 rounded-full bg-[#a3b18a] animate-ping"></span>
                            PORTAL DE ATENCIÓN AL CLIENTE
                        </span>
                        <span class="text-xs font-mono dynamic-muted">TECNOFIX SOLUTIONS • SOPORTEC</span>
                    </div>

                    <h1 class="font-titulos font-bold dynamic-title text-3xl sm:text-4xl lg:text-5xl leading-[1.12] tracking-tight">
                        Reparación Profesional y Confiable para tus Computadoras y Equipos.
                    </h1>

                    <p class="text-base sm:text-lg leading-relaxed opacity-90 max-w-2xl">
                        En TecnoFix Solutions (SoporTec) cuidamos tu equipo como si fuera nuestro. Revisamos tu computadora sin costo, te explicamos el problema con claridad y te damos un presupuesto justo antes de realizar cualquier reparación.
                    </p>

                    <div class="pt-2 flex flex-wrap items-center gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-7 py-3.5 bg-[#588157] text-white font-bold text-sm uppercase tracking-wider rounded-lg shadow-lg hover:bg-[#a3b18a] hover:text-[#16241d] transition-all flex items-center gap-2.5">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8v-10h-8v10zm0-18v6h8V3h-8z"/></svg>
                                <span>Ir a Mi Panel de Seguimiento</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-7 py-3.5 bg-[#588157] text-white font-bold text-sm uppercase tracking-wider rounded-lg shadow-lg hover:bg-[#a3b18a] hover:text-[#16241d] transition-all flex items-center gap-2.5">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                                <span>Iniciar Sesión en el Sistema</span>
                            </a>
                        @endauth

                        <a href="#servicios" class="px-6 py-3.5 rounded-lg border border-[#588157]/70 hover:bg-[#588157]/20 font-bold text-sm uppercase tracking-wider dynamic-title transition-all">
                            Explorar Servicios
                        </a>
                    </div>
                </div>

                <!-- Columna Derecha: Vista Previa Interactiva de Seguimiento de Orden -->
                <div class="lg:col-span-5">
                    <div class="dynamic-box rounded-xl p-6 shadow-2xl space-y-5">
                        <div class="flex items-center justify-between border-b border-[#588157]/40 pb-3.5">
                            <div>
                                <div class="text-[11px] font-mono dynamic-muted uppercase">EJEMPLO DE TRAZABILIDAD</div>
                                <div class="font-mono font-bold text-sm dynamic-title">FOLIO: ST-2026-000148</div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-[#588157]/25 text-[#a3b18a] text-xs font-mono font-bold">
                                ● EN DIAGNÓSTICO
                            </span>
                        </div>

                        <!-- Barra de progreso visual del servicio -->
                        <div class="space-y-2">
                            <div class="flex justify-between text-xs font-mono">
                                <span class="dynamic-muted">AVANCE DEL SERVICIO</span>
                                <span class="dynamic-title font-bold">60% COMPLETADO</span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-[#24382e] overflow-hidden border border-[#588157]/40">
                                <div class="h-full bg-[#588157] rounded-full" style="width: 60%"></div>
                            </div>
                        </div>

                        <!-- Detalles clave del sistema -->
                        <div class="grid grid-cols-2 gap-3 pt-1">
                            <div class="dynamic-card p-3 rounded-lg">
                                <div class="text-[11px] font-mono dynamic-muted">REVISIÓN INICIAL</div>
                                <div class="font-titulos font-bold text-lg dynamic-title">$0.00 MXN</div>
                            </div>
                            <div class="dynamic-card p-3 rounded-lg">
                                <div class="text-[11px] font-mono dynamic-muted">EVIDENCIA TÉCNICA</div>
                                <div class="font-titulos font-bold text-lg dynamic-title">Fotos + PDF</div>
                            </div>
                            <div class="dynamic-card p-3 rounded-lg">
                                <div class="text-[11px] font-mono dynamic-muted">AUTORIZACIÓN</div>
                                <div class="font-titulos font-bold text-lg dynamic-title">100% Online</div>
                            </div>
                            <div class="dynamic-card p-3 rounded-lg">
                                <div class="text-[11px] font-mono dynamic-muted">GARANTÍA</div>
                                <div class="font-titulos font-bold text-lg dynamic-title">90 Días</div>
                            </div>
                        </div>

                        <div class="text-xs opacity-85 pt-1 border-t border-[#588157]/30 flex items-center justify-between">
                            <span>Consulta tus órdenes activas en tu cuenta</span>
                            <span class="font-mono font-bold dynamic-muted">24/7</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- 2. SERVICIOS ESPECIALIZADOS (SIN REPETICIONES) -->
        <section id="servicios" class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                <div>
                    <span class="text-xs font-mono uppercase tracking-widest dynamic-muted font-bold">CATÁLOGO DE SOPORTE TÉCNICO</span>
                    <h2 class="font-titulos font-bold dynamic-title text-2xl sm:text-3xl uppercase mt-1">¿Cómo Podemos Ayudarte?</h2>
                </div>
                <span class="text-xs font-mono dynamic-muted">HP • Dell • Lenovo • MacBook • ASUS • Acer • MSI</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="dynamic-card rounded-xl p-6 shadow-lg hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between space-y-5 border border-[#588157]/40 hover:border-[#a3b18a]">
                    <div class="space-y-3">
                        <div class="w-11 h-11 rounded-lg bg-[#588157]/20 flex items-center justify-center text-[#a3b18a]">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M17 17H7V7h10v10zm-8-8v6h6V9H9zm12 2v2h-2v2h2v2h-2v2c0 1.1-.9 2-2 2h-2v2h-2v-2h-2v2H9v-2H7c-1.1 0-2-.9-2-2v-2H3v-2h2v-2H3V9h2V7c-1.1.9-2 2-2h2V3h2v2h2V3h2v2h2c1.1 0 2 .9 2 2v2h2v2h-2z"/></svg>
                        </div>
                        <h3 class="font-titulos dynamic-title font-bold text-lg">Equipos que no Encienden</h3>
                        <p class="text-sm leading-relaxed opacity-90">
                            Reparamos tarjetas madre, puertos de carga, pantallas y fallas eléctricas sin obligarte a comprar un equipo nuevo.
                        </p>
                    </div>
                    <div class="pt-3 border-t border-[#588157]/30 flex justify-between items-center text-xs font-mono dynamic-muted">
                        <span>REPARACIÓN SEGURA</span>
                        <span class="font-bold">PIEZAS VERIFICADAS</span>
                    </div>
                </div>

                <div class="dynamic-card rounded-xl p-6 shadow-lg hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between space-y-5 border border-[#588157]/40 hover:border-[#a3b18a]">
                    <div class="space-y-3">
                        <div class="w-11 h-11 rounded-lg bg-[#588157]/20 flex items-center justify-center text-[#a3b18a]">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M4 1h16c1.1 0 2 .9 2 2v4c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V3c0-1.1.9-2 2-2zm0 8h16c1.1 0 2 .9 2 2v4c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2v-4c0-1.1.9-2 2-2zm0 8h16c1.1 0 2 .9 2 2v2c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2v-2c0-1.1.9-2 2-2zM6 4v2h2V4H6zm0 8v2h2v-2H6zm0 8v1h2v-1H6z"/></svg>
                        </div>
                        <h3 class="font-titulos dynamic-title font-bold text-lg">Computadoras de Trabajo</h3>
                        <p class="text-sm leading-relaxed opacity-90">
                            Atención prioritaria para laptops, computadoras de escritorio y servidores de oficina para que tu negocio no se detenga.
                        </p>
                    </div>
                    <div class="pt-3 border-t border-[#588157]/30 flex justify-between items-center text-xs font-mono dynamic-muted">
                        <span>ATENCIÓN RÁPIDA</span>
                        <span class="font-bold">USO EMPRESARIAL</span>
                    </div>
                </div>

                <div class="dynamic-card rounded-xl p-6 shadow-lg hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between space-y-5 border border-[#588157]/40 hover:border-[#a3b18a]">
                    <div class="space-y-3">
                        <div class="w-11 h-11 rounded-lg bg-[#588157]/20 flex items-center justify-center text-[#a3b18a]">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12 3C7.58 3 4 4.79 4 7v10c0 2.21 3.58 4 8 4s8-1.79 8-4V7c0-2.21-3.58-4-8-4zm0 2c3.87 0 6 1.5 6 2s-2.13 2-6 2-6-1.5-6-2 2.13-2 6-2zm0 14c-3.87 0-6-1.5-6-2v-2.23c1.61.78 3.72 1.23 6 1.23s4.39-.45 6-1.23V17c0 .5-2.13 2-6 2zm0-5c-3.87 0-6-1.5-6-2V9.77C7.61 10.55 9.72 11 12 11s4.39-.45 6-1.23V12c0 .5-2.13 2-6 2z"/></svg>
                        </div>
                        <h3 class="font-titulos dynamic-title font-bold text-lg">Respaldo y Rescate de Datos</h3>
                        <p class="text-sm leading-relaxed opacity-90">
                            Recuperamos tus documentos, fotos y programas de discos dañados o equipos lentos con total privacidad y cuidado.
                        </p>
                    </div>
                    <div class="pt-3 border-t border-[#588157]/30 flex justify-between items-center text-xs font-mono dynamic-muted">
                        <span>100% CONFIDENCIAL</span>
                        <span class="font-bold">RESPALDO SEGURO</span>
                    </div>
                </div>

                <div class="dynamic-card rounded-xl p-6 shadow-lg hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between space-y-5 border border-[#588157]/40 hover:border-[#a3b18a]">
                    <div class="space-y-3">
                        <div class="w-11 h-11 rounded-lg bg-[#588157]/20 flex items-center justify-center text-[#a3b18a]">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M15 13V5c0-1.66-1.34-3-3-3S9 3.34 9 5v8c-1.21.91-2 2.37-2 4 0 2.76 2.24 5 5 5s5-2.24 5-5c0-1.63-.79-3.09-2-4zm-4-8c0-.55.45-1 1-1s1 .45 1 1h-1v1h1v2h-1v1h1v2h-2V5z"/></svg>
                        </div>
                        <h3 class="font-titulos dynamic-title font-bold text-lg">Limpieza y Mayor Velocidad</h3>
                        <p class="text-sm leading-relaxed opacity-90">
                            Eliminamos el sobrecalentamiento y el ruido del ventilador, dejando tu computadora más rápida, fresca y lista para usarse.
                        </p>
                    </div>
                    <div class="pt-3 border-t border-[#588157]/30 flex justify-between items-center text-xs font-mono dynamic-muted">
                        <span>PRUEBA COMPLETA</span>
                        <span class="font-bold">LISTO PARA USAR</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. FLUJO DE TRABAJO INTERACTIVO (PESTAÑAS POR FASE) -->
        <section id="proceso" class="dynamic-card rounded-2xl p-6 md:p-10 shadow-xl border border-[#588157]/50 space-y-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-[#588157]/40 pb-5">
                <div>
                    <span class="text-xs font-mono uppercase tracking-widest dynamic-muted font-bold">TRAZABILIDAD PASO A PASO</span>
                    <h2 class="font-titulos font-bold dynamic-title text-2xl sm:text-3xl uppercase mt-1">¿Cómo Funciona Nuestro Servicio?</h2>
                </div>
                <div class="text-xs font-mono dynamic-muted">Selecciona cada etapa para ver los detalles</div>
            </div>

            <!-- Botones de Etapas -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5" id="step-tabs">
                <button onclick="selectStep(0)" class="step-btn active-step p-3.5 rounded-xl text-left border border-[#588157] bg-[#588157] text-white transition-all">
                    <div class="text-[11px] font-mono opacity-85">ETAPA 01</div>
                    <div class="font-titulos font-bold text-sm uppercase mt-0.5">Ingreso</div>
                </button>
                <button onclick="selectStep(1)" class="step-btn p-3.5 rounded-xl text-left border border-[#588157]/50 dynamic-box hover:border-[#a3b18a] transition-all">
                    <div class="text-[11px] font-mono dynamic-muted">ETAPA 02</div>
                    <div class="font-titulos font-bold text-sm uppercase dynamic-title mt-0.5">Diagnóstico $0</div>
                </button>
                <button onclick="selectStep(2)" class="step-btn p-3.5 rounded-xl text-left border border-[#588157]/50 dynamic-box hover:border-[#a3b18a] transition-all">
                    <div class="text-[11px] font-mono dynamic-muted">ETAPA 03</div>
                    <div class="font-titulos font-bold text-sm uppercase dynamic-title mt-0.5">Cotización</div>
                </button>
                <button onclick="selectStep(3)" class="step-btn p-3.5 rounded-xl text-left border border-[#588157]/50 dynamic-box hover:border-[#a3b18a] transition-all">
                    <div class="text-[11px] font-mono dynamic-muted">ETAPA 04</div>
                    <div class="font-titulos font-bold text-sm uppercase dynamic-title mt-0.5">Reparación</div>
                </button>
                <button onclick="selectStep(4)" class="step-btn col-span-2 sm:col-span-1 p-3.5 rounded-xl text-left border border-[#588157]/50 dynamic-box hover:border-[#a3b18a] transition-all">
                    <div class="text-[11px] font-mono dynamic-muted">ETAPA 05</div>
                    <div class="font-titulos font-bold text-sm uppercase dynamic-title mt-0.5">Entrega</div>
                </button>
            </div>

            <!-- Panel Dinámico de Etapa Seleccionada -->
            <div class="dynamic-box rounded-xl p-6 md:p-8 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-8 space-y-2">
                    <span id="step-badge" class="inline-block px-2.5 py-0.5 rounded bg-[#588157]/25 text-[#a3b18a] font-mono text-xs font-bold">FASE 01 • RECEPCIÓN EN TALLER</span>
                    <h3 id="step-title" class="font-titulos font-bold text-2xl dynamic-title uppercase">Ingreso & Registro Fotográfico</h3>
                    <p id="step-desc" class="text-sm sm:text-base leading-relaxed opacity-90">
                        Recepción formal, revisión física de tu equipo, registro con fotografías y entrega de tu comprobante de recepción con folio único de rastreo.
                    </p>
                </div>
                <div class="md:col-span-4 dynamic-card rounded-lg p-4 border border-[#588157]/40 space-y-1.5">
                    <div class="text-xs font-mono dynamic-muted uppercase">ENTREGABLE AL CLIENTE</div>
                    <div id="step-deliverable" class="font-subtitulos font-bold text-sm dynamic-title">Comprobante PDF de Recepción y Folio Único</div>
                </div>
            </div>
        </section>

        <!-- 4. BLOQUE DE TRANSPARENCIA Y PREGUNTAS FRECUENTES (CONTENIDO ÚNICO, NO REPETIDO EN FOOTER) -->
        <section id="beneficios" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Columna Izquierda (5 cols): Esquema Transparente de Cotización y Fidelidad -->
            <div id="garantias" class="lg:col-span-5 dynamic-card rounded-2xl p-6 md:p-8 shadow-xl border border-[#588157]/50 space-y-5">
                <div>
                    <span class="text-xs font-mono uppercase tracking-widest dynamic-muted font-bold">REGLAS CLARAS DESDE EL INICIO</span>
                    <h2 class="font-titulos font-bold dynamic-title text-2xl uppercase mt-1">Transparencia y Beneficios</h2>
                </div>

                <div class="space-y-3">
                    <div class="dynamic-box rounded-xl p-4 space-y-1">
                        <div class="flex items-center justify-between">
                            <span class="font-subtitulos font-bold text-sm uppercase dynamic-title">Aprobación Antes de Reparar</span>
                            <span class="font-mono text-xs font-bold text-[#a3b18a]">100% DIGITAL</span>
                        </div>
                        <p class="text-xs leading-relaxed opacity-90">
                            Ninguna reparación con costo inicia sin tu autorización explícita desde tu portal, donde ves el desglose exacto de mano de obra y refacciones.
                        </p>
                    </div>

                    <div class="dynamic-box rounded-xl p-4 space-y-1">
                        <div class="flex items-center justify-between">
                            <span class="font-subtitulos font-bold text-sm uppercase dynamic-title">Anticipo para Refacciones</span>
                            <span class="font-mono text-xs font-bold text-[#a3b18a]">50% AL APROBAR</span>
                        </div>
                        <p class="text-xs leading-relaxed opacity-90">
                            Al autorizar tu presupuesto, se solicita un anticipo del 50% para surtir refacciones originales verificadas y el resto se liquida al entregarte tu equipo funcionando.
                        </p>
                    </div>

                    <div class="dynamic-box rounded-xl p-4 space-y-1 border-l-4 border-l-[#a3b18a]">
                        <div class="flex items-center justify-between">
                            <span class="font-subtitulos font-bold text-sm uppercase dynamic-title">Programa de Fidelidad</span>
                            <span class="font-mono text-xs font-bold text-[#a3b18a]">15% DESCUENTO</span>
                        </div>
                        <p class="text-xs leading-relaxed opacity-90">
                            Al superar 5 equipos reparados con nosotros, el sistema aplica automáticamente un 15% de descuento directo a partir de tu 6.ª orden de servicio.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha (7 cols): Preguntas Frecuentes Interactivas (Acordeón) -->
            <div class="lg:col-span-7 dynamic-card rounded-2xl p-6 md:p-8 shadow-xl border border-[#588157]/50 space-y-5">
                <div>
                    <span class="text-xs font-mono uppercase tracking-widest dynamic-muted font-bold">RESOLVEMOS TUS DUDAS</span>
                    <h2 class="font-titulos font-bold dynamic-title text-2xl uppercase mt-1">Preguntas Frecuentes del Servicio</h2>
                </div>

                <div class="space-y-3">
                    <details class="dynamic-box rounded-xl p-4 group" open>
                        <summary class="font-subtitulos font-bold text-sm sm:text-base dynamic-title cursor-pointer flex items-center justify-between list-none">
                            <span>¿Tiene algún costo si decido no aceptar la cotización?</span>
                            <span class="font-mono text-lg dynamic-muted group-open:rotate-45 transition-transform">+</span>
                        </summary>
                        <p class="text-sm opacity-90 mt-3 pt-3 border-t border-[#588157]/30 leading-relaxed">
                            No. La revisión y el diagnóstico inicial son completamente gratuitos ($0 MXN). Si decides rechazar el presupuesto, puedes cancelar la orden desde tu portal indicando el motivo y recoger tu equipo sin cargo.
                        </p>
                    </details>

                    <details class="dynamic-box rounded-xl p-4 group">
                        <summary class="font-subtitulos font-bold text-sm sm:text-base dynamic-title cursor-pointer flex items-center justify-between list-none">
                            <span>¿Cómo puedo ver qué falla tiene mi computadora antes de pagar?</span>
                            <span class="font-mono text-lg dynamic-muted group-open:rotate-45 transition-transform">+</span>
                        </summary>
                        <p class="text-sm opacity-90 mt-3 pt-3 border-t border-[#588157]/30 leading-relaxed">
                            Nuestros técnicos suben el diagnóstico detallado junto con evidencia fotográfica real de tu equipo directamente a tu orden en SoporTec para que sepas exactamente qué se encontró.
                        </p>
                    </details>

                    <details class="dynamic-box rounded-xl p-4 group">
                        <summary class="font-subtitulos font-bold text-sm sm:text-base dynamic-title cursor-pointer flex items-center justify-between list-none">
                            <span>¿Qué cubre la garantía oficial de 90 días?</span>
                            <span class="font-mono text-lg dynamic-muted group-open:rotate-45 transition-transform">+</span>
                        </summary>
                        <p class="text-sm opacity-90 mt-3 pt-3 border-t border-[#588157]/30 leading-relaxed">
                            Cubre cualquier defecto de funcionamiento relacionado con la reparación realizada o las refacciones instaladas durante 90 días naturales posteriores a la fecha de entrega registrada en tu comprobante PDF.
                        </p>
                    </details>

                    <details class="dynamic-box rounded-xl p-4 group">
                        <summary class="font-subtitulos font-bold text-sm sm:text-base dynamic-title cursor-pointer flex items-center justify-between list-none">
                            <span>¿Mis archivos personales están seguros durante la reparación?</span>
                            <span class="font-mono text-lg dynamic-muted group-open:rotate-45 transition-transform">+</span>
                        </summary>
                        <p class="text-sm opacity-90 mt-3 pt-3 border-t border-[#588157]/30 leading-relaxed">
                            Sí. Operamos bajo protocolos estrictos de confidencialidad y trazabilidad por número de serie, asegurando que tu información permanezca íntegra y privada en todo momento.
                        </p>
                    </details>
                </div>
            </div>

        </section>

    </main>

    <!-- FOOTER INFERIOR ÚNICO (HORARIOS, POLÍTICAS Y UBICACIÓN SIN DUPLICAR ARRIBA) -->
    <footer class="w-full dynamic-footer border-t pt-10 pb-6 px-6 md:px-12 text-xs mt-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8 pb-8 border-b border-[#588157]">
            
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
                    SERVICIO PROFESIONAL Y TRANSPARENTE PARA TU EQUIPO
                </div>
            </div>

            <div id="horarios" class="space-y-3">
                <h4 class="font-bold dynamic-title uppercase font-subtitulos tracking-wider">HORARIOS DE TALLER</h4>
                <ul class="space-y-1.5 text-[13px]">
                    <li class="flex justify-between"><span class="dynamic-title">Lunes a Viernes:</span> <span class="font-mono font-bold dynamic-title">08:00 - 19:00</span></li>
                    <li class="flex justify-between"><span class="dynamic-title">Sábados:</span> <span class="font-mono font-bold dynamic-title">09:00 - 15:00</span></li>
                    <li class="flex justify-between pt-1 border-t border-[#588157]/50"><span class="font-bold dynamic-muted">Seguimiento Web:</span> <span class="font-mono font-bold dynamic-title">24/7 Portal</span></li>
                </ul>
            </div>

            <div id="politicas" class="space-y-3">
                <h4 class="font-bold dynamic-title uppercase font-subtitulos tracking-wider">POLÍTICAS DE SERVICIO</h4>
                <ul class="space-y-1.5 text-[13px] dynamic-title list-disc list-inside">
                    <li>Diagnóstico inicial sin costo ni compromiso.</li>
                    <li>Garantía de 90 días naturales en toda reparación.</li>
                    <li>Sustitución con piezas originales verificadas por almacén.</li>
                    <li>Descuento fidelidad: 15% directo a partir del 6° equipo.</li>
                </ul>
            </div>

            <div id="contacto" class="space-y-3">
                <h4 class="font-bold dynamic-title uppercase font-subtitulos tracking-wider">CONTACTO Y UBICACIÓN DE LABORATORIO</h4>
                <p class="dynamic-title text-[13px] leading-relaxed">
                    Av. Tecnológica 1024, Edificio Alfa, Lab 3B
                </p>
                <p class="dynamic-title text-[13px]">
                    Mesa de Control: <span class="font-bold">soporte@tecnofix.local</span>
                </p>
                <p class="dynamic-title text-[13px]">
                    Línea Directa: <span class="font-bold">+52 (55) 8920-8324</span>
                </p>
            </div>

        </div>

        <div class="max-w-7xl mx-auto pt-4 flex flex-col sm:flex-row justify-between items-center text-sm font-mono dynamic-title">
            <div>
                © 2026 TecnoFix Solutions. Todos los derechos reservados. SoporTec Architecture
            </div>
        </div>
    </footer>

    <!-- SCRIPTS DE INTERACTIVIDAD Y TEMA -->
    <script>
        function toggleTheme() {
            document.documentElement.classList.toggle('light-mode');
            const isLight = document.documentElement.classList.contains('light-mode');
            localStorage.setItem('theme', isLight ? 'light' : 'dark');
        }

        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.add('light-mode');
        }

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
</body>
</html>