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
                    <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-3 py-2.5 rounded transition-colors dynamic-title hover:bg-[#588157]/40">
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

                    <a href="{{ route('cliente.perfil') }}" class="flex items-center justify-between px-3 py-2.5 rounded transition-colors bg-[#588157] text-white font-bold">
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
                        <span class="lg:hidden dynamic-title truncate">MI PERFIL</span>
                        <span class="hidden lg:inline dynamic-title truncate">MI PERFIL DE CLIENTE</span>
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

            <!-- CONTENIDO PRINCIPAL: PERFIL -->
            <main class="flex-grow p-6 text-xs overflow-y-auto">
                <div class="max-w-3xl mx-auto space-y-6">
                    @if (session('success'))
                        <div class="bg-emerald-950/80 border border-emerald-500/50 text-emerald-300 p-4 rounded flex items-center gap-2">
                            <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                                        @if ($errors->any())
                        <div class="bg-rose-950/80 border border-rose-500/50 text-rose-300 p-4 rounded space-y-1">
                            <div class="font-bold uppercase text-sm">Restricción de Validación:</div>
                            <ul class="list-disc list-inside pl-4 text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="admin-card p-8 rounded">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-[#588157]/50">
                            <svg class="w-7 h-7 fill-current text-[#a3b18a]" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
                            <div>
                                <h2 class="text-lg font-bold dynamic-title uppercase tracking-wider font-titulos">
                                    Mi Perfil
                                </h2>
                                <p class="text-sm dynamic-muted">
                                    Consulta tus datos de registro y actualiza tu información personal.
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('cliente.perfil.update') }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block font-subtitulos uppercase dynamic-muted mb-2">Fecha de Registro en el Sistema</label>
                                <input type="text" value="{{ Auth::user()->created_at ? Auth::user()->created_at->format('d/m/Y H:i') : 'N/A' }}" readonly class="w-full rounded p-3 font-mono cursor-not-allowed opacity-80">
                            </div>

                            <div>
                                <label class="block font-subtitulos uppercase dynamic-muted mb-2">Nombre Completo / Usuario</label>
                                <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required class="w-full rounded p-3 outline-none">
                            </div>

                            <div>
                                <label class="block font-subtitulos uppercase dynamic-muted mb-2">Correo Electrónico</label>
                                <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required class="w-full rounded p-3 outline-none">
                            </div>

                            <div>
                                <label class="block font-subtitulos uppercase dynamic-muted mb-2">Número Telefónico</label>
                                <input type="text" name="telefono" value="{{ old('telefono', Auth::user()->cliente->telefono ?? Auth::user()->telefono ?? '') }}" required class="w-full rounded p-3 outline-none">
                            </div>

                            <div>
                                <label class="block font-subtitulos uppercase dynamic-muted mb-2">Contraseña Actual (requerida solo si cambias tu correo)</label>
                                <input type="password" name="current_password" autocomplete="current-password" placeholder="Ingresa tu contraseña actual si modificas tu correo" class="w-full rounded p-3 outline-none">
                            </div>

                            <div class="pt-4 border-t border-[#588157]/50 flex justify-end">
                                <button type="submit" class="px-6 py-3 rounded bg-[#588157] text-white font-bold font-subtitulos uppercase tracking-wider hover:bg-[#a3b18a] hover:text-[#1d2e26] transition-colors">
                                    Actualizar Mis Datos
                                </button>
                            </div>
                                                </form>
                    </div>

                    <!-- CAMBIO DE CONTRASEÑA CLIENTE -->
                    <div class="admin-card p-8 rounded">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-[#588157]/50">
                            <svg class="w-6 h-6 fill-current text-[#a3b18a]" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                            <div>
                                <h2 class="text-lg font-bold dynamic-title uppercase tracking-wider font-titulos">
                                    Cambiar Contraseña
                                </h2>
                                <p class="text-sm dynamic-muted">
                                    Actualiza tu contraseña de acceso (mínimo 8 caracteres; acepta letras, números y signos).
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('perfil.password.update') }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block font-subtitulos uppercase dynamic-muted mb-2">Contraseña Actual *</label>
                                <input type="password" name="current_password" required autocomplete="current-password"
                                    placeholder="Ingresa tu contraseña actual"
                                    class="w-full rounded p-3 outline-none">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-subtitulos uppercase dynamic-muted mb-2">Nueva Contraseña *</label>
                                    <input type="password" name="password" required minlength="8" autocomplete="new-password"
                                        placeholder="Mínimo 8 caracteres"
                                        class="w-full rounded p-3 outline-none">
                                </div>

                                <div>
                                    <label class="block font-subtitulos uppercase dynamic-muted mb-2">Confirmar Nueva Contraseña *</label>
                                    <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"
                                        placeholder="Repite la nueva contraseña"
                                        class="w-full rounded p-3 outline-none">
                                </div>
                            </div>

                            <div class="pt-4 border-t border-[#588157]/50 flex justify-end">
                                <button type="submit" class="px-6 py-3 rounded bg-[#588157] text-white font-bold font-subtitulos uppercase tracking-wider hover:bg-[#a3b18a] hover:text-[#1d2e26] transition-colors">
                                    Actualizar Contraseña
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
</x-app-layout>