@extends('layouts.private')

@section('title', 'Gestión de Personal')
@section('page-title', 'Cuentas Activas de Empleados')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 font-mono text-sm">
    @if (session('success'))
        <div class="bg-emerald-950/80 border border-emerald-500/50 text-emerald-300 p-4 rounded flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="noir-card bg-[#111318] border border-[#2d3038] p-6 space-y-4">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 pb-4 border-b border-[#2d3038]">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[#ffb800]">manage_accounts</span>
                <h2 class="text-sm font-bold text-white uppercase tracking-wider">GESTIÓN DE PERSONAL // CUENTAS ACTIVAS</h2>
            </div>
            <a href="{{ route('admin.users.create') }}" class="px-3 py-1.5 bg-[#ffb800] text-[#0d0f12] font-bold uppercase rounded hover:bg-white transition-colors">
                + Crear Empleado
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#182238] text-white uppercase text-xs border-b border-[#2d3038]">
                        <th class="p-3 font-semibold tracking-wider">NOMBRE EMPLEADO</th>
                        <th class="p-3 font-semibold tracking-wider">CORREO ELECTRÓNICO</th>
                        <th class="p-3 font-semibold tracking-wider">ROL</th>
                        <th class="p-3 font-semibold tracking-wider">FECHA REGISTRO</th>
                        <th class="p-3 font-semibold tracking-wider">ESTADO</th>
                        <th class="p-3 font-semibold tracking-wider text-right">ACCIÓN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#2d3038] text-white">
                    @forelse ($empleados as $emp)
                        <tr class="hover:bg-[#16181f]/50 transition-colors">
                            <td class="p-3 font-bold">{{ $emp->name }}</td>
                            <td class="p-3 text-[#8a8e9b]">{{ $emp->email }}</td>
                            <td class="p-3">
                                <form action="{{ route('admin.personal.rol', $emp->id) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role_id" class="bg-[#16241d] border border-[#588157] text-[#dad7cd] text-[13px] font-bold uppercase px-2.5 py-1 rounded focus:outline-none">
                                        @foreach (($roles ?? []) as $rolOption)
                                            <option value="{{ $rolOption->id }}" {{ $emp->role_id == $rolOption->id ? 'selected' : '' }}>
                                                {{ strtoupper($rolOption->nombre) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-2.5 py-1 bg-[#588157] text-[#dad7cd] hover:bg-[#3a5a40] border border-[#a3b18a] font-extrabold uppercase rounded text-xs transition-colors cursor-pointer">
                                        GUARDAR ROL
                                    </button>
                                </form>
                            </td>
                            <td class="p-3 text-[#8a8e9b]">{{ $emp->created_at ? $emp->created_at->format('d/m/Y') : 'N/A' }}</td>
                            <td class="p-3">
                                @if(boolval($emp->activo))
                                    <span class="px-2 py-0.5 text-xs font-bold border rounded uppercase bg-emerald-950/80 border-emerald-500/50 text-emerald-400">
                                        ACTIVO
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-bold border rounded uppercase bg-rose-950/80 border-rose-500/50 text-rose-400">
                                        DADO DE BAJA
                                    </span>
                                @endif
                            </td>
                            <td class="p-3 text-right">
                                <form id="form-toggle-{{ $emp->id }}" action="{{ route('admin.personal.toggle', $emp->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    @if(boolval($emp->activo))
                                        <button type="button" data-form-id="form-toggle-{{ $emp->id }}" data-nombre="{{ $emp->name }}" data-activo="{{ $emp->activo ? '1' : '0' }}" onclick="abrirModalConfirmacionEstado(this)" class="px-3 py-1 bg-rose-600/20 border border-rose-500 text-rose-400 hover:bg-rose-600 hover:text-white font-bold uppercase rounded transition-colors text-xs">
                                            DAR DE BAJA
                                        </button>
                                    @else
                                        <button type="submit" class="px-3 py-1 bg-emerald-600/20 border border-emerald-500 text-emerald-400 hover:bg-emerald-600 hover:text-white font-bold uppercase rounded transition-colors text-xs">
                                            ACTIVAR CUENTA
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-[#8a8e9b] uppercase">No hay empleados registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL INTERNO DE CONFIRMACIÓN DE ESTADO OPERACIONAL (SIN ALERTAS DEL NAVEGADOR) -->
<div id="modal-confirmar-estado" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4 z-50">
    <div class="noir-card bg-[#111318] border border-[#2d3038] p-6 max-w-md w-full space-y-4 font-mono text-sm rounded text-white shadow-2xl">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pb-3 border-b border-[#2d3038]">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 fill-current text-amber-400" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
                <h3 class="text-sm font-bold uppercase tracking-wider">CONFIRMAR CAMBIO OPERACIONAL</h3>
            </div>
            <button type="button" onclick="cerrarModalConfirmacionEstado()" class="text-[#8a8e9b] hover:text-white">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
            </button>
        </div>

        <p id="texto-confirmar-estado" class="text-[#c5c8d4] leading-relaxed">
            ¿Deseas cambiar el estado operacional de esta cuenta?
        </p>

        <div class="flex justify-end gap-3 pt-3 border-t border-[#2d3038]">
            <button type="button" onclick="cerrarModalConfirmacionEstado()"
                class="px-4 py-2 bg-[#181a20] border border-[#2d3038] text-white rounded hover:bg-[#252830] uppercase font-bold">
                CANCELAR
            </button>
            <button type="button" id="btn-ejecutar-confirmacion" style="color: #ffffff;"
                class="px-5 py-2 bg-[#588157] !text-white font-extrabold uppercase rounded hover:bg-[#a3b18a] hover:text-[#1d2e26] transition-colors">
                CONFIRMAR CAMBIO
            </button>
        </div>
    </div>
</div>

<script>
let formularioPendienteId = null;

function abrirModalConfirmacionEstado(btn) {
    formularioPendienteId = btn.dataset.formId;
    const nombreEmpleado = btn.dataset.nombre || '';
    const estaActivo = btn.dataset.activo === '1';
    const accion = estaActivo ? 'DAR DE BAJA (suspender acceso)' : 'REACTIVAR (restaurar acceso)';
    const contenedor = document.getElementById('texto-confirmar-estado');
    contenedor.textContent = '';
    contenedor.append('Estás a punto de ');
    const strongAccion = document.createElement('strong');
    strongAccion.className = 'text-white';
    strongAccion.textContent = accion;
    contenedor.append(strongAccion, ' la cuenta operativa de ');
    const strongNombre = document.createElement('strong');
    strongNombre.className = 'text-[#a3b18a]';
    strongNombre.textContent = nombreEmpleado;
    contenedor.append(strongNombre, '. ¿Deseas continuar?');
    document.getElementById('modal-confirmar-estado').classList.remove('hidden');
}

function cerrarModalConfirmacionEstado() {
    formularioPendienteId = null;
    document.getElementById('modal-confirmar-estado').classList.add('hidden');
}

document.getElementById('btn-ejecutar-confirmacion').addEventListener('click', function() {
    if (formularioPendienteId) {
        document.getElementById(formularioPendienteId).submit();
    }
});
</script>
@endsection