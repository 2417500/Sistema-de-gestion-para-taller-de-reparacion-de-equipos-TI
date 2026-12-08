@extends('layouts.private')

@section('title', 'Mi Perfil')
@section('page-title', 'Configuración de Cuenta Operativa')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 font-mono text-sm">

    @if (session('success'))
        <div class="bg-emerald-950/80 border border-emerald-500/50 text-emerald-300 p-4 rounded flex items-center gap-2">
            <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-rose-950/80 border border-rose-500/50 text-rose-300 p-4 rounded space-y-1">
            <div class="flex items-center gap-2 font-bold uppercase">
                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
                <span>Restricción de Validación:</span>
            </div>
            <ul class="list-disc list-inside pl-5 text-[13px]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="noir-card bg-[#111318] border border-[#2d3038] p-8 rounded">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 gap-3 mb-6 pb-4 border-b border-[#2d3038]">
            <div class="flex items-center gap-3">
                <svg class="w-7 h-7 fill-current text-[#a3b18a]" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
                <div>
                    <h2 class="text-base font-bold text-white uppercase tracking-wider">
                        MI PERFIL DE PERSONAL
                    </h2>
                    <p class="text-[13px] text-[#8a8e9b]">
                        Consulta tus credenciales operativas y actualiza únicamente tus datos de contacto permitidos.
                    </p>
                </div>
            </div>

            <span class="px-2.5 py-1 bg-[#18261f] border border-[#588157] text-[#a3b18a] font-bold uppercase text-xs rounded">
                {{ strtoupper(Auth::user()->role->nombre ?? 'OPERATIVO') }}
            </span>
        </div>

        <form action="{{ route('perfil.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1.5 font-bold">Fecha de Registro en el Sistema (Solo Lectura)</label>
                    <input type="text" value="{{ Auth::user()->created_at ? Auth::user()->created_at->format('d/m/Y H:i') : 'N/A' }}" readonly
                        class="w-full bg-[#181a20] border border-[#2d3038] text-[#8a8e9b] p-3 rounded font-mono cursor-not-allowed opacity-75">
                </div>

                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1.5 font-bold">Estado Operativo (Restringido a Admin)</label>
                    <input type="text" value="{{ Auth::user()->activo ? 'CUENTA ACTIVA // AUTORIZADA' : 'INACTIVA' }}" readonly
                        class="w-full bg-[#181a20] border border-[#2d3038] text-emerald-400 font-bold p-3 rounded font-mono cursor-not-allowed opacity-75">
                </div>
            </div>

            <div>
                <label class="block text-[#8a8e9b] uppercase text-sm mb-1.5 font-bold">Nombre Completo / Empleado *</label>
                <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required maxlength="255"
                    class="w-full bg-[#181a20] border border-[#2d3038] text-white p-3 rounded focus:border-[#588157] focus:outline-none">
            </div>

            <div>
                <label class="block text-[#8a8e9b] uppercase text-sm mb-1.5 font-bold">Correo Electrónico Institucional *</label>
                <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required maxlength="255"
                    class="w-full bg-[#181a20] border border-[#2d3038] text-white p-3 rounded focus:border-[#588157] focus:outline-none">
            </div>

            <div>
                <label class="block text-[#8a8e9b] uppercase text-sm mb-1.5 font-bold">Número Telefónico (10 dígitos) *</label>
                <input type="text" name="telefono" value="{{ old('telefono', Auth::user()->telefono ?? '') }}" required
                    pattern="[0-9]{10}" maxlength="10" minlength="10" inputmode="numeric"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                    placeholder="Ej: 5512345678"
                    class="w-full bg-[#181a20] border border-[#2d3038] text-white p-3 rounded focus:border-[#588157] focus:outline-none">
            </div>

            <div class="pt-4 border-t border-[#2d3038] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 gap-4">
                <span class="text-sm text-[#8a8e9b]">* Por política de seguridad, el rol y estatus solo pueden ser modificados por Administración.</span>
                <button type="submit" style="color: #ffffff;"
                    class="px-6 py-3 rounded bg-[#588157] !text-white font-extrabold uppercase tracking-wider hover:bg-[#a3b18a] hover:text-[#1d2e26] transition-colors shrink-0">
                    ACTUALIZAR MIS DATOS
                </button>
            </div>
        </form>
    </div>

    <!-- CAMBIO DE CONTRASEÑA -->
    <div class="noir-card bg-[#111318] border border-[#2d3038] p-8 rounded">
        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-[#2d3038]">
            <svg class="w-6 h-6 fill-current text-[#a3b18a]" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
            <div>
                <h2 class="text-base font-bold text-white uppercase tracking-wider">
                    SEGURIDAD Y CAMBIO DE CONTRASEÑA
                </h2>
                <p class="text-[13px] text-[#8a8e9b]">
                    Actualiza tu clave de acceso en cualquier momento (mínimo 8 caracteres; acepta letras, números y signos).
                </p>
            </div>
        </div>

        <form action="{{ route('perfil.password.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-[#8a8e9b] uppercase text-sm mb-1.5 font-bold">Contraseña Actual *</label>
                <input type="password" name="current_password" required autocomplete="current-password"
                    placeholder="Ingresa tu contraseña actual"
                    class="w-full bg-[#181a20] border border-[#2d3038] text-white p-3 rounded focus:border-[#588157] focus:outline-none">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1.5 font-bold">Nueva Contraseña *</label>
                    <input type="password" name="password" required minlength="8" autocomplete="new-password"
                        placeholder="Mínimo 8 caracteres"
                        class="w-full bg-[#181a20] border border-[#2d3038] text-white p-3 rounded focus:border-[#588157] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1.5 font-bold">Confirmar Nueva Contraseña *</label>
                    <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"
                        placeholder="Repite la nueva contraseña"
                        class="w-full bg-[#181a20] border border-[#2d3038] text-white p-3 rounded focus:border-[#588157] focus:outline-none">
                </div>
            </div>

            <div class="pt-4 border-t border-[#2d3038] flex justify-end">
                <button type="submit" style="color: #ffffff;"
                    class="px-6 py-3 rounded bg-[#588157] !text-white font-extrabold uppercase tracking-wider hover:bg-[#a3b18a] hover:text-[#1d2e26] transition-colors">
                    CAMBIAR CONTRASEÑA
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
