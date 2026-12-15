<x-guest-layout>
    <!-- BOTÓN REGRESAR A INTERFAZ PÚBLICA (SUPERIOR IZQUIERDA) -->
    <a href="{{ url('/') }}" class="fixed top-5 left-5 z-50 flex items-center gap-2 px-3.5 py-2 rounded border border-[#588157] bg-[#16241d]/90 hover:bg-[#588157] text-[#dad7cd] hover:text-white text-xs font-bold uppercase tracking-wider shadow-lg transition-all">
        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        <span>Volver al Inicio</span>
    </a>

    <!-- Estado de Sesión / Mensaje de Éxito al Cambiar Contraseña -->
    <x-auth-session-status class="mb-4 text-emerald-400 font-mono text-xs" :status="session('status')" />

    @if (session('success'))
        <div class="mb-4 p-3 bg-emerald-950/80 border border-emerald-500/50 text-emerald-300 font-mono text-sm rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 border-b border-[#588157] pb-3">
        <h2 class="text-base font-bold uppercase tracking-wider dynamic-title font-titulos">Identificación de Terminal</h2>
        <p class="dynamic-muted text-[13px] font-subtitulos mt-1">Ingrese credenciales de operador técnico o cliente.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Credencial / Correo Electrónico" class="block text-xs font-bold uppercase dynamic-muted font-subtitulos mb-1" />
            <x-text-input id="email" class="block w-full px-3 py-2.5 rounded text-xs outline-none focus:border-[#588157]" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="usuario@tecnofix.local" />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-rose-400 font-mono" />
        </div>

        <!-- Contraseña -->
        <div>
            <x-input-label for="password" value="Contraseña de Seguridad" class="block text-xs font-bold uppercase dynamic-muted font-subtitulos mb-1" />
            <x-text-input id="password" class="block w-full px-3 py-2.5 rounded text-xs outline-none focus:border-[#588157]"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-rose-400 font-mono" />
        </div>

        <!-- Recordarme & Olvidé contraseña -->
        <div class="flex items-center justify-between text-sm pt-2">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" class="accent-[#588157] rounded border-[#588157]" name="remember">
                <span class="dynamic-muted text-[13px]">Recordar terminal</span>
            </label>

            <a class="dynamic-muted hover:underline text-[13px] transition-colors" href="{{ route('password.custom.request') }}">
                ¿Olvidó contraseña?
            </a>
        </div>

        <div class="pt-4 flex items-center justify-between border-t border-[#588157]">
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="text-sm font-bold uppercase dynamic-muted hover:text-[#588157] transition-colors">
                    Registrar Cuenta
                </a>
            @endif

            <button type="submit" class="px-5 py-2.5 bg-[#a3b18a] text-[#344e41] font-bold text-sm uppercase tracking-wider rounded hover:bg-[#588157] hover:text-white transition-colors shadow">
                Acceder al Workbench
            </button>
        </div>
    </form>
</x-guest-layout>