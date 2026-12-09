@extends('layouts.private')

@section('title', 'Recepción de Equipos')
@section('page-title', 'Nueva Orden de Recepción')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 font-mono text-sm">
    
    @if (session('error'))
        <div class="bg-rose-950/80 border border-rose-500/50 text-rose-300 p-4 rounded flex items-center gap-2">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <form action="{{ route('recepcion.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" autocomplete="off">
        @csrf

        <!-- 1. DATOS DEL CLIENTE -->
        <div class="noir-card bg-[#111318] border border-[#2d3038] p-6 space-y-4 rounded">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-[#2d3038]">
                <h2 class="text-sm font-bold text-white uppercase tracking-wider">1. INFORMACIÓN DEL CLIENTE</h2>

                <div class="flex flex-wrap items-center gap-2">
                    <span id="cliente-status" class="hidden px-2.5 py-1 text-xs font-extrabold border rounded uppercase bg-[#344e41] border-[#588157] text-[#dad7cd]">
                        CLIENTE EXISTENTE SELECCIONADO
                    </span>

                    <button type="button" id="btn-limpiar-cliente"
                        class="hidden px-2.5 py-1 text-xs font-bold uppercase rounded border border-[#588157] text-[#dad7cd] bg-[#16241d] hover:bg-[#3a5a40] transition-colors">
                        X Nuevo Cliente
                    </button>

                    <button type="button" id="btn-toggle-clientes"
                        class="px-3 py-1.5 text-[13px] font-extrabold uppercase rounded bg-[#588157] text-[#dad7cd] border border-[#a3b18a] hover:bg-[#3a5a40] transition-colors shadow cursor-pointer">
                        + AGREGAR CLIENTE EXISTENTE
                    </button>
                </div>
            </div>

            <!-- PANEL DESPLEGABLE DE CLIENTES EXISTENTES -->
            <div id="panel-clientes-existentes" class="hidden p-4 rounded border border-[#588157] bg-[#16241d] space-y-3">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                    <label for="buscador-clientes-lista" class="text-[13px] font-bold uppercase text-[#dad7cd]">
                        Buscar Cliente Registrado (Nombre, Correo o Teléfono):
                    </label>
                    <button type="button" id="btn-cerrar-clientes" class="text-sm uppercase font-bold text-[#a3b18a] hover:text-white cursor-pointer">
                        Cerrar [X]
                    </button>
                </div>

                <input type="text" id="buscador-clientes-lista"
                    placeholder="Escribe el nombre, correo o teléfono para filtrar..."
                    class="w-full bg-[#181a20] border border-[#588157] text-white p-2.5 rounded focus:outline-none">

                <div id="lista-clientes-resultados" class="max-h-52 overflow-y-auto divide-y divide-[#588157]/40 border border-[#588157]/60 rounded bg-[#1d2e26]">
                    @forelse (($clientesExistentes ?? []) as $cli)
                        <button type="button"
                            data-email="{{ $cli->email }}"
                            data-name="{{ $cli->name }}"
                            data-telefono="{{ $cli->telefono ?? '' }}"
                            data-search="{{ strtolower($cli->name . ' ' . $cli->email . ' ' . ($cli->telefono ?? '')) }}"
                            class="item-cliente-existente w-full text-left px-3 py-2.5 hover:bg-[#3a5a40] transition-colors flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 cursor-pointer">
                            <div>
                                <span class="font-bold text-white text-sm">{{ $cli->name }}</span>
                                <span class="text-[13px] text-[#a3b18a] ml-2">({{ $cli->email }})</span>
                            </div>
                            <span class="text-[13px] font-mono text-[#dad7cd]">Tel: {{ $cli->telefono ?? 'Sin teléfono' }}</span>
                        </button>
                    @empty
                        <div class="p-3 text-center text-[#a3b18a] text-sm">No hay clientes registrados aún en el sistema.</div>
                    @endforelse
                </div>
            </div>

            <input type="hidden" id="cliente_existente_flag" name="cliente_existente_flag" value="0">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Correo Electrónico *</label>
                    <input type="email" id="cliente_email" name="cliente_email" required value="{{ old('cliente_email') }}" autocomplete="off"
                        class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none transition-colors"
                        placeholder="ejemplo@correo.com">
                </div>

                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Nombre Completo *</label>
                    <input type="text" id="cliente_name" name="cliente_name" required value="{{ old('cliente_name') }}" autocomplete="off"
                        class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none transition-colors"
                        placeholder="Nombre y Apellidos">
                </div>

                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Teléfono de Contacto *</label>
                    <input type="text" id="cliente_telefono" name="cliente_telefono" required value="{{ old('cliente_telefono') }}" autocomplete="off"
                        class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none transition-colors"
                        placeholder="5512345678">
                </div>
            </div>
        </div>

        <!-- 2. DATOS DEL EQUIPO Y PRIORIDAD -->
        <div class="noir-card bg-[#111318] border border-[#2d3038] p-6 space-y-4 rounded">
            <h2 class="text-sm font-bold text-white uppercase tracking-wider pb-3 border-b border-[#2d3038]">2. DATOS DEL EQUIPO & PRIORIDAD</h2>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Tipo de Equipo *</label>
                    <select name="tipo_equipo" required class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">
                        <option value="Laptop">Laptop</option>
                        <option value="PC de Escritorio">PC de Escritorio</option>
                        <option value="All-in-One">All-in-One</option>
                        <option value="Consola">Consola</option>
                        <option value="Servidor">Servidor</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Marca *</label>
                    <input type="text" name="marca" required value="{{ old('marca') }}" placeholder="Dell, HP, Lenovo..."
                        class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Modelo *</label>
                    <input type="text" name="modelo" required value="{{ old('modelo') }}" placeholder="Inspiron 15, ThinkPad..."
                        class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">N?mero de Serie / IMEI *</label>
                    <input type="text" name="numero_serie" required value="{{ old('numero_serie') }}" placeholder="SN-XXXXXX"
                        class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Tipo de Servicio *</label>
                    <select name="tipo_servicio" required class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">
                        <option value="Diagnostico">Diagnóstico</option>
                        <option value="Reparacion">Reparación Directa</option>
                        <option value="Mantenimiento">Mantenimiento Preventivo</option>
                        <option value="Garantia">Garantía</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Nivel de Prioridad *</label>
                    <select name="prioridad" required class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">
                        <option value="NORMAL">NORMAL (Estándar)</option>
                        <option value="URGENTE">URGENTE (Prioridad Alta)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Fecha Límite Sugerida *</label>
                    <input type="date" id="fecha_limite" name="fecha_limite" value="{{ date('Y-m-d', strtotime('+3 days')) }}" min="{{ date('Y-m-d') }}" required
                        class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-[#8a8e9b] uppercase text-sm mb-1 font-bold">Falla Reportada & Estado Físico Inicial *</label>
                <textarea name="falla_reportada" rows="3" required placeholder="Describe lo que reporta el cliente, rayones, golpes o detalles del equipo..."
                    class="w-full bg-[#181a20] border border-[#2d3038] text-white p-2.5 rounded focus:border-[#588157] focus:outline-none">{{ old('falla_reportada') }}</textarea>
            </div>
        </div>

        <!-- 3. EVIDENCIA FOTOGRÁFICA DIVIDIDA -->
        <div class="noir-card bg-[#111318] border border-[#2d3038] p-6 space-y-4 rounded">
            <h2 class="text-sm font-bold text-white uppercase tracking-wider pb-3 border-b border-[#2d3038]">3. EVIDENCIA FOTOGRÁFICA (ENTRADA)</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-white font-bold uppercase text-[13px]">Fotografías del Equipo (Carcasa, Pantalla, Serie)</label>
                    <input type="file" name="fotos_equipo[]" multiple accept="image/*"
                        class="w-full bg-[#181a20] border border-[#2d3038] text-[#8a8e9b] p-2 rounded file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-bold file:bg-[#588157] file:text-[#dad7cd]">
                </div>

                <div class="space-y-2">
                    <label class="block text-white font-bold uppercase text-[13px]">Fotografías Extras (Cargador, Mochila, Funda)</label>
                    <input type="file" name="fotos_extras[]" multiple accept="image/*"
                        class="w-full bg-[#181a20] border border-[#2d3038] text-[#8a8e9b] p-2 rounded file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-bold file:bg-[#588157] file:text-[#dad7cd]">
                </div>
            </div>
        </div>

        <!-- BOT?N DE PROCESAR -->
        <div class="flex justify-end pt-2">
            <button type="submit" class="px-6 py-3 bg-[#588157] text-[#dad7cd] border border-[#a3b18a] font-extrabold uppercase rounded hover:bg-[#3a5a40] transition-colors flex items-center gap-2 shadow-lg cursor-pointer">
                <span>REGISTRAR & IMPRIMIR TICKET DE RECEPCIÓN</span>
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnToggle = document.getElementById('btn-toggle-clientes');
    const btnCerrar = document.getElementById('btn-cerrar-clientes');
    const btnLimpiar = document.getElementById('btn-limpiar-cliente');
    const panel = document.getElementById('panel-clientes-existentes');
    const inputFiltro = document.getElementById('buscador-clientes-lista');
    const inputEmail = document.getElementById('cliente_email');
    const inputNombre = document.getElementById('cliente_name');
    const inputTelefono = document.getElementById('cliente_telefono');
    const statusTag = document.getElementById('cliente-status');
    const flag = document.getElementById('cliente_existente_flag');
    const items = document.querySelectorAll('.item-cliente-existente');

    function filtrar(termino) {
        const q = (termino || '').toLowerCase().trim();
        items.forEach(item => {
            const texto = item.getAttribute('data-search') || '';
            item.style.display = (q === '' || texto.includes(q)) ? '' : 'none';
        });
    }

    if (btnToggle && panel) {
        btnToggle.addEventListener('click', function (e) {
            e.preventDefault();
            panel.classList.toggle('hidden');
            if (!panel.classList.contains('hidden') && inputFiltro) {
                inputFiltro.value = '';
                filtrar('');
                inputFiltro.focus();
            }
        });
    }

    if (btnCerrar && panel) {
        btnCerrar.addEventListener('click', function (e) {
            e.preventDefault();
            panel.classList.add('hidden');
        });
    }

    if (inputFiltro) {
        inputFiltro.addEventListener('input', function () {
            filtrar(this.value);
        });
    }

    items.forEach(item => {
        item.addEventListener('click', function (e) {
            e.preventDefault();
            const email = this.getAttribute('data-email') || '';
            const name = this.getAttribute('data-name') || '';
            const telefono = this.getAttribute('data-telefono') || '';

            if (inputEmail) { inputEmail.value = email; inputEmail.readOnly = true; }
            if (inputNombre) { inputNombre.value = name; inputNombre.readOnly = true; }
            if (inputTelefono) { inputTelefono.value = telefono; inputTelefono.readOnly = true; }
            if (flag) flag.value = '1';
            if (statusTag) statusTag.classList.remove('hidden');
            if (btnLimpiar) btnLimpiar.classList.remove('hidden');
            if (panel) panel.classList.add('hidden');
        });
    });

    if (btnLimpiar) {
        btnLimpiar.addEventListener('click', function (e) {
            e.preventDefault();
            if (inputEmail) { inputEmail.value = ''; inputEmail.readOnly = false; }
            if (inputNombre) { inputNombre.value = ''; inputNombre.readOnly = false; }
            if (inputTelefono) { inputTelefono.value = ''; inputTelefono.readOnly = false; }
            if (flag) flag.value = '0';
            if (statusTag) statusTag.classList.add('hidden');
            btnLimpiar.classList.add('hidden');
        });
    }

    // Búsqueda dinámica de cliente registrado mediante fetch() al endpoint JSON autorizado
    if (inputEmail) {
        inputEmail.addEventListener('blur', function () {
            const term = this.value.trim();
            if (this.readOnly || term.length < 5 || !term.includes('@')) return;

            fetch(`{{ route('recepcion.buscarCliente') }}?term=${encodeURIComponent(term)}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.ok ? response.json() : null)
            .then(data => {
                if (data && data.encontrado) {
                    inputEmail.value = data.email || term;
                    inputEmail.readOnly = true;
                    if (inputNombre) { inputNombre.value = data.name || ''; inputNombre.readOnly = true; }
                    if (inputTelefono) { inputTelefono.value = data.telefono || ''; inputTelefono.readOnly = true; }
                    if (flag) flag.value = '1';
                    if (statusTag) statusTag.classList.remove('hidden');
                    if (btnLimpiar) btnLimpiar.classList.remove('hidden');
                }
            })
            .catch(() => {});
        });
    }
});
</script>
<!-- SOPORTEC_RECEPCION_LOADER_START -->
<div id="soportec-loader-overlay" style="display:none; position:fixed; inset:0; background:rgba(10,18,14,0.94); z-index:99999; flex-direction:column; align-items:center; justify-content:center; font-family:monospace; color:#e2e8f0; backdrop-filter:blur(4px);">
    <div id="soportec-spinner-box" style="display:flex; flex-direction:column; align-items:center; gap:18px;">
        <div style="width:64px; height:64px; border:5px solid rgba(74,222,128,0.2); border-top-color:#4ade80; border-radius:50%; animation:soportecSpin 0.85s linear infinite;"></div>
        <div style="font-size:1.25rem; font-weight:700; letter-spacing:0.15em; color:#4ade80;">CARGANDO...</div>
        <div style="font-size:0.85rem; color:#94a3b8;">Registrando orden y generando comprobante</div>
    </div>
    <div id="soportec-done-box" style="display:none; flex-direction:column; align-items:center; gap:18px;">
        <div style="width:72px; height:72px; border-radius:50%; background:rgba(34,197,94,0.18); border:3px solid #22c55e; display:flex; align-items:center; justify-content:center; box-shadow:0 0 25px rgba(34,197,94,0.45);">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>
        <div style="font-size:1.35rem; font-weight:800; letter-spacing:0.18em; color:#22c55e;">REALIZADO</div>
        <div style="font-size:0.85rem; color:#cbd5e1;">Redirigiendo a descarga de comprobante...</div>
    </div>
</div>
<style>
@keyframes soportecSpin { to { transform: rotate(360deg); } }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('form');
    forms.forEach(function (form) {
        const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
        if (!submitBtn) return;
        const btnText = (submitBtn.innerText || submitBtn.value || '').toUpperCase();
        if (!btnText.includes('REGISTRAR')) return;

        form.addEventListener('submit', async function (e) {
            if (!form.checkValidity()) return;
            e.preventDefault();

            const overlay = document.getElementById('soportec-loader-overlay');
            const spinnerBox = document.getElementById('soportec-spinner-box');
            const doneBox = document.getElementById('soportec-done-box');

            submitBtn.disabled = true;
            spinnerBox.style.display = 'flex';
            doneBox.style.display = 'none';
            overlay.style.display = 'flex';

            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: (form.method || 'POST').toUpperCase(),
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html,application/xhtml+xml,application/json'
                    }
                });

                if (response.redirected && response.url) {
                    spinnerBox.style.display = 'none';
                    doneBox.style.display = 'flex';
                    setTimeout(function () {
                        window.location.href = response.url;
                    }, 1200);
                    return;
                }

                const contentType = response.headers.get('content-type') || '';
                if (contentType.includes('application/json')) {
                    const data = await response.json();
                    if (data.redirect || data.url) {
                        spinnerBox.style.display = 'none';
                        doneBox.style.display = 'flex';
                        setTimeout(function () {
                            window.location.href = data.redirect || data.url;
                        }, 1200);
                        return;
                    }
                }

                const htmlText = await response.text();
                if (response.ok && !htmlText.includes('is-invalid') && !htmlText.includes('The ') && !htmlText.includes('El campo')) {
                    spinnerBox.style.display = 'none';
                    doneBox.style.display = 'flex';
                    setTimeout(function () {
                        document.open();
                        document.write(htmlText);
                        document.close();
                    }, 1200);
                } else {
                    overlay.style.display = 'none';
                    submitBtn.disabled = false;
                    document.open();
                    document.write(htmlText);
                    document.close();
                }
            } catch (err) {
                overlay.style.display = 'none';
                submitBtn.disabled = false;
                form.submit();
            }
        });
    });
});
</script>
<!-- SOPORTEC_RECEPCION_LOADER_END -->
@endsection