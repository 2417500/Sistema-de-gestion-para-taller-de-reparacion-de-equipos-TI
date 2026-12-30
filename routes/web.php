<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

/*
|--------------------------------------------------------------------------
| Web Routes - SoporTec (Sistema Multitenant & Control Técnico)
|--------------------------------------------------------------------------
*/

// ------------------------------------------------------------------------
// 1. RUTAS PÚBLICAS (Portal de Inicio, Seguimiento y Cotizaciones)
// ------------------------------------------------------------------------

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('throttle:15,1')->get('/seguimiento', function () {
    $codigo = request('codigo');
    $orden = null;
    $refaccionesCotizadas = [];
    
    // Consulta automática si el usuario autenticado es un Cliente
    if (!$codigo && Auth::check()) {
        $user = Auth::user();
        $rol = strtolower(trim($user->role->nombre ?? ''));
        if (str_contains($rol, 'client')) {
            $cliente = DB::table('clientes')->where('user_id', $user->id)->first();
            if ($cliente) {
                $equipo = DB::table('equipos')->where('cliente_id', $cliente->id)->latest()->first();
                if ($equipo) {
                    $codigo = $equipo->numero_serie;
                }
            }
        }
    }

    if ($codigo) {
        $orden = DB::table('orden_servicios')
            ->leftJoin('equipos', 'orden_servicios.equipo_id', '=', 'equipos.id')
            ->leftJoin('clientes', 'equipos.cliente_id', '=', 'clientes.id')
            ->leftJoin('users', 'clientes.user_id', '=', 'users.id')
            ->select(
                'orden_servicios.*', 'equipos.cliente_id',
                'equipos.marca',
                'equipos.modelo',
                'equipos.numero_serie',
                'equipos.tipo_equipo',
                'users.name as cliente_nombre',
                'users.email as cliente_email',
                'users.telefono as cliente_telefono'
            )
            ->where('orden_servicios.codigo_servicio', $codigo)
            ->orWhere('equipos.numero_serie', $codigo)
            ->first();

        if ($orden) {
            $refaccionesCotizadas = DB::table('solicitudes_repuestos')
                ->join('inventario', 'solicitudes_repuestos.item_id', '=', 'inventario.id')
                ->where('solicitudes_repuestos.orden_id', $orden->id)
                ->select('inventario.nombre', 'solicitudes_repuestos.cantidad', 'inventario.precio_unitario')
                ->get();
        }
    }
    
    return view('welcome', compact('orden', 'codigo', 'refaccionesCotizadas'));
})->name('seguimiento');

// ACEPTAR O RECHAZAR COTIZACIÓN POR PARTE DEL CLIENTE
Route::post('/cotizacion/responder', function () {
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Debes iniciar sesión para responder una cotización.');
    }
    $ordenId = intval(request('orden_id'));
    $ordenCheck = DB::table('orden_servicios')
        ->join('equipos', 'orden_servicios.equipo_id', '=', 'equipos.id')
        ->join('clientes', 'equipos.cliente_id', '=', 'clientes.id')
        ->where('orden_servicios.id', $ordenId)
        ->select('clientes.user_id')
        ->first();
    $rolActual = strtolower(trim(Auth::user()->role->nombre ?? ''));
    if (!$ordenCheck || ($ordenCheck->user_id !== Auth::id() && !in_array($rolActual, ['admin', 'administrador', 'recepcion']))) {
        abort(403, 'No tienes autorización para responder esta cotización.');
    }
    request()->validate([
        'orden_id' => 'required|integer',
        'accion' => 'required|in:aceptar,rechazar',
        'nota_cliente' => 'nullable|string|max:1000',
    ]);
    $accion = request('accion');
    $nota = trim((string)request('nota_cliente', ''));

    $ordenActual = DB::table('orden_servicios')->where('id', $ordenId)->first();
    if (!$ordenActual || strtolower($ordenActual->estado) !== 'cotizado') {
        return back()->with('error', 'Esta orden no tiene una cotización pendiente de respuesta.');
    }
    $notaActualizada = ($ordenActual->falla_reportada ?? '') . "\n\n[Respuesta Cliente " . date('Y-m-d H:i') . "]: " . $nota;

    if ($accion === 'rechazar') {
        if ($nota === '') {
            return back()->with('error', 'Por favor escribe el motivo o descripción de por qué deseas cancelar la orden.');
        }
        DB::table('orden_servicios')->where('id', $ordenId)->update([
            'estado' => 'Cancelado',
            'falla_reportada' => $notaActualizada,
            'motivo_cancelacion' => $nota,
            'cancelado_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('solicitudes_repuestos')->where('orden_id', $ordenId)->update(['estado' => 'RECHAZADO']);
        return back()->with('success', 'Has CANCELADO la cotización y registrado el motivo de cancelación.');
    } else {
        $notaAceptada = $notaActualizada . "\n[ESTADO COTIZACIÓN]: ACEPTADA POR EL CLIENTE";
        DB::table('orden_servicios')->where('id', $ordenId)->update([
            'estado' => 'En_Proceso',
            'falla_reportada' => $notaAceptada,
            'updated_at' => now(),
        ]);
        return back()->with('success', '¡Cotización ACEPTADA! El técnico comenzará la reparación tras la autorización de Almacén.');
    }
})->name('cotizacion.responder');

// IMPRESIÓN DE TICKET DE RECEPCIÓN
Route::get('/recepcion/imprimir/{id}', function ($id) {
    if (!Auth::check()) { return redirect()->route('login'); }
    $rImp = strtolower(trim(Auth::user()->role->nombre ?? ''));
    if (!in_array($rImp, ['admin', 'administrador', 'recepcion', 'tecnico', 'almacen'])) { return redirect()->route('home'); }
    $orden = DB::table('orden_servicios')
        ->leftJoin('equipos', 'orden_servicios.equipo_id', '=', 'equipos.id')
        ->leftJoin('clientes', 'equipos.cliente_id', '=', 'clientes.id')
        ->leftJoin('users as cliente_user', 'clientes.user_id', '=', 'cliente_user.id')
        ->leftJoin('users as recepcion_user', 'orden_servicios.recepcion_id', '=', 'recepcion_user.id')
        ->select(
            'orden_servicios.*', 'equipos.cliente_id',
            'equipos.marca',
            'equipos.modelo',
            'equipos.numero_serie',
            'equipos.tipo_equipo',
            'cliente_user.name as cliente_nombre',
            'cliente_user.email as cliente_email',
            'cliente_user.telefono as cliente_telefono',
            'recepcion_user.name as recepcionista'
        )
        ->where('orden_servicios.id', $id)
        ->first();

    return view('recepcion.imprimir', compact('orden'));
})->name('recepcion.imprimir');

// ------------------------------------------------------------------------
// 2. RECUPERACIÓN DE CONTRASEÑA (SMS SIMULADO & GMAIL)
// ------------------------------------------------------------------------

Route::get('/forgot-password-custom', function () {
    return view('auth.forgot-password-custom');
})->middleware('guest')->name('password.custom.request');

Route::middleware('throttle:5,10')->post('/forgot-password-custom/send', function () {
    $metodo = request('metodo');
    $contacto = trim(request('contacto'));

    $user = DB::table('users')
        ->where('email', $contacto)
        ->orWhere('telefono', $contacto)
        ->first();

    if (!$user) {
        session(['reset_user_id' => 0, 'reset_codigo' => Hash::make(bin2hex(random_bytes(16))), 'reset_expires_at' => now()->addMinutes(10)->timestamp, 'reset_attempts' => 0, 'reset_metodo' => $metodo, 'reset_contacto' => $contacto]);
        return redirect()->route('password.custom.verify')->with('success', 'Si los datos coinciden con una cuenta activa, hemos enviado un código de verificación válido por 10 minutos.');
    }

    $codigo = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        // Código OTP generado de forma segura (no se registra en logs por seguridad)

    session([
        'reset_user_id' => $user->id,
        'reset_codigo' => Hash::make($codigo),
        'reset_expires_at' => now()->addMinutes(10)->timestamp,
        'reset_attempts' => 0,
        'reset_metodo' => $metodo,
        'reset_contacto' => $contacto
    ]);

    return redirect()->route('password.custom.verify')
        ->with('success', "Si los datos coinciden con una cuenta activa, hemos enviado un código de verificación válido por 10 minutos.");
})->middleware('guest')->name('password.custom.send');

Route::get('/forgot-password-custom/verify', function () {
    if (!session('reset_user_id')) {
        return redirect()->route('password.custom.request');
    }
    return view('auth.verify-code-custom');
})->middleware('guest')->name('password.custom.verify');

Route::middleware('throttle:5,10')->post('/forgot-password-custom/reset', function () {
    $codigoIngresado = trim(request('codigo'));
    $password = request('password');
    $passwordConfirmation = request('password_confirmation');

    $codigoGuardado = session('reset_codigo');
    $userId = session('reset_user_id');

    $expiresAt = session('reset_expires_at', 0);
    $attempts = intval(session('reset_attempts', 0));

    if (now()->timestamp > $expiresAt || $attempts >= 5) {
        session()->forget(['reset_user_id', 'reset_codigo', 'reset_code_hash', 'reset_expires_at', 'reset_attempts', 'reset_metodo', 'reset_contacto', 'reset_channel']);
        return redirect()->route('password.custom.request')
            ->with('error', 'El código ha expirado o superaste el límite de 5 intentos. Solicita uno nuevo.');
    }

    if (!$codigoGuardado || !Hash::check($codigoIngresado, $codigoGuardado)) {
        session(['reset_attempts' => $attempts + 1]);
        return back()->with('error', 'El código de 6 dígitos ingresado es incorrecto.');
    }

    if ($password !== $passwordConfirmation || strlen($password) < 8) {
        return back()->with('error', 'Las contraseñas no coinciden o la clave es menor a 8 caracteres.');
    }

    DB::table('users')->where('id', $userId)->update([
        'password' => Hash::make($password),
        'updated_at' => now()
    ]);

    session()->forget(['reset_user_id', 'reset_codigo', 'reset_code_hash', 'reset_expires_at', 'reset_attempts', 'reset_metodo', 'reset_contacto', 'reset_channel']);

    return redirect()->route('login')->with('success', '¡Contraseña actualizada exitosamente! Ya puedes iniciar sesión con tu nueva clave.');
})->middleware('guest')->name('password.custom.reset');


// ------------------------------------------------------------------------
// 3. RUTAS AUTENTICADAS (Panel Privado y Flujo Operativo)
// ------------------------------------------------------------------------

Route::middleware(['auth', 'verified'])->group(function () {

    // Helper inline para validar roles sin romper ninguna consulta
    $obtenerRolNormalizado = function () {
        $u = Auth::user();
        $raw = $u->role->nombre ?? $u->rol->nombre ?? ($u->role ?? ($u->rol ?? 'cliente'));
        if (is_object($raw)) {
            $raw = $raw->nombre ?? $raw->name ?? 'cliente';
        }
        return strtolower(trim(str_replace(
            ['á', 'é', 'í', 'ó', 'ú', 'Á', 'É', 'Í', 'Ó', 'Ú'],
            ['a', 'e', 'i', 'o', 'u', 'a', 'e', 'i', 'o', 'u'],
            (string) $raw
        )));
    };
    
    // DASHBOARD PRINCIPAL CON REDIRECCIÓN POR ROL
    Route::get('/dashboard', function () use ($obtenerRolNormalizado) {
        $user = Auth::user();
        $rolNombre = $obtenerRolNormalizado();

        if (str_contains($rolNombre, 'client')) {
            $cliente = DB::table('clientes')->where('user_id', $user->id)->first();
            
            $ordenes = DB::table('orden_servicios')
                ->join('equipos', 'orden_servicios.equipo_id', '=', 'equipos.id')
                ->where('equipos.cliente_id', $cliente->id ?? 0)
                ->select('orden_servicios.*', 'equipos.cliente_id', 'equipos.marca', 'equipos.modelo', 'equipos.numero_serie', 'equipos.tipo_equipo')
                ->orderBy('orden_servicios.id', 'desc')
                ->paginate(10)->withQueryString();

            return view('cliente.dashboard', compact('ordenes'));
        }

        if (str_contains($rolNombre, 'almac')) {
            return redirect()->route('almacen.index');
        }

        $ordenes = DB::table('orden_servicios')
            ->leftJoin('equipos', 'orden_servicios.equipo_id', '=', 'equipos.id')
            ->leftJoin('clientes', 'equipos.cliente_id', '=', 'clientes.id')
            ->leftJoin('users as cliente_user', 'clientes.user_id', '=', 'cliente_user.id')
            ->leftJoin('users as tecnico', 'orden_servicios.tecnico_id', '=', 'tecnico.id')
            ->select(
                'orden_servicios.*', 'equipos.cliente_id',
                'equipos.marca',
                'equipos.modelo',
                'equipos.numero_serie',
                'equipos.tipo_equipo',
                'cliente_user.name as cliente_nombre',
                'tecnico.name as tecnico_nombre'
            )
            ->orderBy('orden_servicios.id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard', compact('ordenes'));
    })->name('dashboard');

    // BÚSQUEDA AUTOMÁTICA DE CLIENTES PARA RECEPCIÓN (JSON + FETCH)
    Route::get('/recepcion/buscar-cliente', function () use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'recepcion', 'recepcionista'])) {
            return response()->json(['error' => 'No autorizado'], 403);
        }
        $term = trim(request('term'));

        if (strlen($term) < 2) {
            return response()->json(['encontrado' => false]);
        }

        $cliente = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')->whereRaw('LOWER(roles.nombre) = ?', ['cliente'])
            ->where(function($q) use ($term) {
                $q->where('users.email', 'LIKE', "%{$term}%")
                  ->orWhere('users.telefono', 'LIKE', "%{$term}%")
                  ->orWhere('users.name', 'LIKE', "%{$term}%");
            })
            ->select('users.name', 'users.email', 'users.telefono')
            ->first();

        if ($cliente) {
            return response()->json([
                'encontrado' => true,
                'name' => $cliente->name,
                'email' => $cliente->email,
                'telefono' => $cliente->telefono
            ]);
        }

        return response()->json(['encontrado' => false]);
    })->name('recepcion.buscarCliente');

    // PERFIL Y ACTUALIZACIÓN DEL CLIENTE ("MI PERFIL")
    Route::get('/cliente/perfil', function () {
        return view('cliente.perfil');
    })->name('cliente.perfil');

    Route::put('/cliente/perfil', function () {
        $user = Auth::user();
        $nuevoEmail = trim((string)request('email', $user->email));
        $cambioEmail = strtolower($nuevoEmail) !== strtolower($user->email);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'telefono' => 'required|string|max:20',
        ];
        if ($cambioEmail) {
            $rules['current_password'] = 'required|current_password';
        }
        request()->validate($rules);

        $datosUpdate = [
            'name' => request('name'),
            'email' => $nuevoEmail,
            'telefono' => request('telefono'),
            'updated_at' => now(),
        ];
        if ($cambioEmail) {
            $datosUpdate['email_verified_at'] = null;
        }

        DB::table('users')->where('id', $user->id)->update($datosUpdate);

        DB::table('clientes')->where('user_id', $user->id)->update([
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Tus datos de perfil han sido actualizados correctamente.');
    })->name('cliente.perfil.update');

    // MENÚ CLIENTE: COTIZACIONES PENDIENTES
    Route::get('/cliente/cotizaciones', function () {
        $user = Auth::user();
        $cliente = DB::table('clientes')->where('user_id', $user->id)->first();
        
        $ordenes = DB::table('orden_servicios')
            ->join('equipos', 'orden_servicios.equipo_id', '=', 'equipos.id')
            ->where('equipos.cliente_id', $cliente->id ?? 0)
            ->select('orden_servicios.*', 'equipos.cliente_id', 'equipos.marca', 'equipos.modelo', 'equipos.numero_serie', 'equipos.tipo_equipo')
            ->orderBy('orden_servicios.id', 'desc')
            ->paginate(10)->withQueryString();

        $ordenesIds = $ordenes->pluck('id')->toArray();

        $refaccionesGrouped = DB::table('solicitudes_repuestos')
            ->join('inventario', 'solicitudes_repuestos.item_id', '=', 'inventario.id')
            ->whereIn('solicitudes_repuestos.orden_id', $ordenesIds)
            ->select('solicitudes_repuestos.orden_id', 'inventario.nombre', 'solicitudes_repuestos.cantidad', 'inventario.precio_unitario')
            ->get()
            ->groupBy('orden_id');

        return view('cliente.cotizaciones', compact('ordenes', 'refaccionesGrouped'));
    })->name('cliente.cotizaciones');

    // MENÚ CLIENTE: HISTORIAL
    Route::get('/cliente/historial', function () {
        $user = Auth::user();
        $cliente = DB::table('clientes')->where('user_id', $user->id)->first();
        
        $ordenes = DB::table('orden_servicios')
            ->join('equipos', 'orden_servicios.equipo_id', '=', 'equipos.id')
            ->where('equipos.cliente_id', $cliente->id ?? 0)
            ->select('orden_servicios.*', 'equipos.cliente_id', 'equipos.marca', 'equipos.modelo', 'equipos.numero_serie', 'equipos.tipo_equipo')
            ->orderBy('orden_servicios.id', 'desc')
            ->paginate(10)->withQueryString();

        return view('cliente.historial', compact('ordenes'));
    })->name('cliente.historial');

    // MÓDULO ALMACÉN & CONTROL DE STOCK (PROTEGIDO PARA ADMIN Y ALMACÉN)
    Route::get('/almacen', function () use ($obtenerRolNormalizado) {
        $rol = $obtenerRolNormalizado();
        if (!in_array($rol, ['admin', 'administrador', 'almacen'])) {
            return redirect()->route('dashboard')->with('error', 'Acceso restringido al módulo de Almacén.');
        }

        $refacciones = DB::table('inventario')->where('tipo', '!=', 'herramienta')->get();
        $herramientas = DB::table('inventario')->where('tipo', 'herramienta')->get();

        $herramientasParaEnviar = DB::table('prestamos_herramientas')
            ->join('users', 'prestamos_herramientas.tecnico_id', '=', 'users.id')
            ->join('inventario', 'prestamos_herramientas.item_id', '=', 'inventario.id')
            ->where('prestamos_herramientas.estado', 'AUTORIZADO_ADMIN')
            ->select('prestamos_herramientas.*', 'users.name as tecnico_nombre', 'inventario.nombre as herramienta_nombre')
            ->orderBy('prestamos_herramientas.id', 'desc')
            ->get();

        $prestamosActivos = DB::table('prestamos_herramientas')
            ->join('users', 'prestamos_herramientas.tecnico_id', '=', 'users.id')
            ->join('inventario', 'prestamos_herramientas.item_id', '=', 'inventario.id')
            ->whereIn('prestamos_herramientas.estado', ['ENVIADO_TECNICO', 'EN_USO'])
            ->select('prestamos_herramientas.*', 'users.name as tecnico_nombre', 'inventario.nombre as herramienta_nombre')
            ->orderBy('prestamos_herramientas.id', 'desc')
            ->get();

        $solicitudesAutorizadas = DB::table('solicitudes_repuestos')
            ->join('orden_servicios', 'solicitudes_repuestos.orden_id', '=', 'orden_servicios.id')
            ->join('users', 'solicitudes_repuestos.tecnico_id', '=', 'users.id')
            ->join('inventario', 'solicitudes_repuestos.item_id', '=', 'inventario.id')
            ->where('solicitudes_repuestos.estado', 'APROBADO')
            ->select('solicitudes_repuestos.*', 'orden_servicios.codigo_servicio', 'users.name as tecnico_nombre', 'inventario.nombre as item_nombre')
            ->orderBy('solicitudes_repuestos.id', 'desc')
            ->get();

        $historialBajas = DB::table('herramientas')
            ->leftJoin('users', 'herramientas.baja_por_id', '=', 'users.id')
            ->where(function ($q) {
                $q->where('herramientas.estado_inventario', 'baja')
                  ->orWhereNotNull('herramientas.fecha_baja');
            })
            ->select('herramientas.*', 'users.name as baja_por_nombre')
            ->orderBy('herramientas.fecha_baja', 'desc')
            ->get();

        $herramientasActivas = DB::table('herramientas')
            ->where('estado_inventario', '!=', 'baja')
            ->whereNull('fecha_baja')
            ->orderBy('nombre', 'asc')
            ->orderBy('numero_serie', 'asc')
            ->get();

                $herramientasVacias = DB::table('herramientas')
            ->where('herramientas.estado_inventario', 'agotado')
            ->whereNull('herramientas.fecha_baja')
            ->get()
            ->map(function ($h) {
                $ultimoReporte = DB::table('prestamos_herramientas')
                    ->leftJoin('users', 'prestamos_herramientas.tecnico_id', '=', 'users.id')
                    ->where('prestamos_herramientas.herramienta_id', $h->id)
                    ->where('prestamos_herramientas.estado', 'DEVUELTO_FINALIZADO')
                    ->orderBy('prestamos_herramientas.id', 'desc')
                    ->select(
                        'users.name as tecnico_nombre',
                        'prestamos_herramientas.observaciones_devolucion',
                        'prestamos_herramientas.updated_at as fecha_reporte'
                    )
                    ->first();

                $h->tecnico_reporte = $ultimoReporte->tecnico_nombre ?? 'Sin registro';
                $h->observaciones_reporte = $ultimoReporte->observaciones_devolucion ?? 'Reportada como vacía/dañada';
                $h->fecha_reporte = $ultimoReporte->fecha_reporte ?? $h->updated_at;
                return $h;
            });

                $historialDevoluciones = DB::table('prestamos_herramientas')
            ->join('users', 'prestamos_herramientas.tecnico_id', '=', 'users.id')
            ->join('inventario', 'prestamos_herramientas.item_id', '=', 'inventario.id')
            ->where('prestamos_herramientas.estado', 'DEVUELTO_FINALIZADO')
            ->select(
                'prestamos_herramientas.*',
                'users.name as tecnico_nombre',
                'inventario.nombre as herramienta_nombre'
            )
            ->orderBy('prestamos_herramientas.updated_at', 'desc')
            ->limit(30)
            ->get();

        return view('almacen.index', compact('refacciones', 'herramientas', 'herramientasParaEnviar', 'prestamosActivos', 'solicitudesAutorizadas', 'historialBajas', 'herramientasActivas', 'herramientasVacias', 'historialDevoluciones'));
    })->name('almacen.index');

    Route::post('/almacen/herramientas/{id}/baja', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'almacen'])) {
            return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Almacén.');
        }

        $motivo = trim(request('motivo_baja', ''));
        if ($motivo === '') {
            return back()->with('error', 'Debes indicar el motivo de la baja.');
        }

        DB::table('herramientas')->where('id', $id)->update([
            'estado_inventario' => 'baja',
            'stock_disponible' => 0,
            'motivo_baja' => $motivo,
            'baja_por_id' => Auth::id(),
            'fecha_baja' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Herramienta dada de baja y registrada en el historial.');
    })->name('almacen.herramientas.baja');

    // REABASTECER STOCK DE UN ÍTEM EXISTENTE EN ALMACÉN
    Route::post('/almacen/reabastecer/{id}', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'almacen'])) { return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Almacén.'); }
        $cantidad = intval(request('cantidad', 0));
        
        if ($cantidad <= 0) {
            return back()->with('error', 'Por favor ingresa una cantidad mayor a cero.');
        }

        DB::table('inventario')->where('id', $id)->increment('stock_actual', $cantidad);

        return back()->with('success', "Stock reabastecido correctamente (+{$cantidad} unidades).");
    })->name('almacen.reabastecer');

    // REGISTRAR NUEVO ÍTEM EN ALMACÉN (REFACCIÓN CON PRECIO / HERRAMIENTA SIN PRECIO)
    Route::post('/almacen/nuevo-item', function () use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'almacen'])) { return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Almacén.'); }
        request()->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string',
            'stock_actual' => 'required|integer|min:1',
            'stock_minimo' => 'required|integer|min:1',
            'precio_unitario' => 'nullable|numeric|min:0',
        ]);

        $tipo = request('tipo');
        $precio = ($tipo === 'refaccion') ? floatval(request('precio_unitario', 0)) : 0.00;

        $nombreItem = trim(request('nombre'));
        $cantidadStock = intval(request('stock_actual'));

        DB::table('inventario')->insert([
            'nombre' => $nombreItem,
            'tipo' => $tipo,
            'stock_actual' => $cantidadStock,
            'stock_minimo' => intval(request('stock_minimo')),
            'precio_unitario' => $precio,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($tipo === 'herramienta' && $cantidadStock > 0) {
            $prefijo = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $nombreItem), 0, 3));
            if (strlen($prefijo) < 2) {
                $prefijo = 'HER';
            }

            $contador = 1;
            for ($i = 0; $i < $cantidadStock; $i++) {
                do {
                    $numeroSerie = $prefijo . '-' . str_pad($contador, 3, '0', STR_PAD_LEFT);
                    $existe = DB::table('herramientas')->where('numero_serie', $numeroSerie)->exists();
                    $contador++;
                } while ($existe);

                DB::table('herramientas')->insert([
                    'nombre' => $nombreItem,
                    'marca' => '',
                    'modelo' => '',
                    'numero_serie' => $numeroSerie,
                    'tipo' => 'consumible',
                    'estado_inventario' => 'disponible',
                    'nivel_actual' => 'lleno',
                    'stock_total' => 1,
                    'stock_disponible' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return back()->with('success', '¡Nuevo ítem registrado exitosamente en el catálogo de Almacén con sus IDs de serie únicos!');
    })->name('almacen.nuevoItem');

    // EDITAR ÍTEM DE ALMACÉN (REFACCIÓN: NOMBRE Y PRECIO | HERRAMIENTA: SOLO NOMBRE)
    Route::put('/almacen/item/{id}', function ($id) use ($obtenerRolNormalizado) {
        $rol = $obtenerRolNormalizado();
        if (!in_array($rol, ['admin', 'administrador', 'almacen'])) {
            return redirect()->route('dashboard')->with('error', 'Acceso restringido al módulo de Almacén.');
        }

        request()->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string|in:refaccion,herramienta',
            'stock_minimo' => 'required|integer|min:1',
            'precio_unitario' => 'nullable|numeric|min:0',
        ]);

        $item = DB::table('inventario')->where('id', $id)->first();
        if (!$item) {
            return back()->with('error', 'El ítem seleccionado no existe en el inventario.');
        }

        $datosActualizar = [
            'nombre' => trim(request('nombre')),
            'stock_minimo' => max(1, intval(request('stock_minimo'))),
            'updated_at' => now(),
        ];

        if ($item->tipo !== 'herramienta') {
            $datosActualizar['precio_unitario'] = floatval(request('precio_unitario', 0));
        }

        DB::table('inventario')->where('id', $id)->update($datosActualizar);

        return back()->with('success', '¡Datos del ítem actualizados correctamente!');
    })->name('almacen.editarItem');

    // ALMACÉN ENVÍA HERRAMIENTA Y DESCUENTA STOCK
    Route::post('/almacen/herramientas/enviar/{id}', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'almacen'])) { return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Almacén.'); }
        try {
            DB::transaction(function () use ($id) {
                $prestamo = DB::table('prestamos_herramientas')
                    ->where('id', $id)
                    ->where('estado', 'AUTORIZADO_ADMIN')
                    ->lockForUpdate()
                    ->first();
                if (!$prestamo) {
                    throw new \RuntimeException('PRESTAMO_NO_VALIDO');
                }
                $item = DB::table('inventario')->where('id', $prestamo->item_id)->lockForUpdate()->first();
                if (!$item || ($item->stock_actual - $prestamo->cantidad) < 0) {
                    throw new \RuntimeException('STOCK_INSUFICIENTE');
                }
                DB::table('inventario')->where('id', $item->id)->decrement('stock_actual', $prestamo->cantidad);

                $nombreLimpio = trim($item->nombre);
                $unidadHerr = DB::table('herramientas')
                    ->where('nombre', 'like', '%' . $nombreLimpio . '%')
                    ->where('estado_inventario', 'disponible')
                    ->where('stock_disponible', '>', 0)
                    ->orderBy('id', 'asc')
                    ->lockForUpdate()
                    ->first();

                $datosUpdate = [
                    'estado' => 'ENVIADO_TECNICO',
                    'updated_at' => now()
                ];

                if (!$unidadHerr) {
                    $prefijo = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $item->nombre), 0, 3));
                    if (strlen($prefijo) < 2) {
                        $prefijo = 'HER';
                    }
                    $conteo = DB::table('herramientas')->where('numero_serie', 'like', $prefijo . '-%')->count();
                    $numeroSerie = $prefijo . '-' . str_pad($conteo + 1, 3, '0', STR_PAD_LEFT);

                    $nuevoId = DB::table('herramientas')->insertGetId([
                        'nombre' => $item->nombre,
                        'marca' => '',
                        'modelo' => '',
                        'numero_serie' => $numeroSerie,
                        'tipo' => 'consumible',
                        'estado_inventario' => 'en_uso',
                        'nivel_actual' => 'lleno',
                        'stock_total' => 1,
                        'stock_disponible' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $datosUpdate['herramienta_id'] = $nuevoId;
                    $datosUpdate['numero_serie_asignado'] = $numeroSerie;
                } else {
                    $datosUpdate['herramienta_id'] = $unidadHerr->id;
                    $datosUpdate['numero_serie_asignado'] = $unidadHerr->numero_serie;

                    DB::table('herramientas')->where('id', $unidadHerr->id)->update([
                        'estado_inventario' => 'en_uso',
                        'stock_disponible' => max(0, $unidadHerr->stock_disponible - 1),
                        'updated_at' => now()
                    ]);
                }

                DB::table('prestamos_herramientas')->where('id', $id)->update($datosUpdate);
            });
            return back()->with('success', 'Herramienta ENVIADA al Técnico. Stock actualizado en Almacén.');
        } catch (\RuntimeException $e) {
            $msg = $e->getMessage() === 'STOCK_INSUFICIENTE'
                ? 'No hay suficiente stock en Almacén para enviar esta herramienta.'
                : 'La solicitud de herramienta ya fue procesada o no está autorizada.';
            return back()->with('error', $msg);
        }
    })->name('almacen.herramientas.enviar');

    // ENTREGAR REFACCIÓN INDIVIDUAL EN ALMACÉN (Y DESCONTAR SU STOCK)
    Route::post('/almacen/despachar/{id}', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'almacen'])) { return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Almacén.'); }
        try {
            DB::transaction(function () use ($id) {
                // Primero buscar solicitud individual por su ID; si no existe, respaldar por orden_id
                $solIndividual = DB::table('solicitudes_repuestos')
                    ->where('id', $id)
                    ->where('estado', 'APROBADO')
                    ->lockForUpdate()
                    ->first();

                $solicitudes = $solIndividual
                    ? collect([$solIndividual])
                    : DB::table('solicitudes_repuestos')
                        ->where('orden_id', $id)
                        ->where('estado', 'APROBADO')
                        ->lockForUpdate()
                        ->get();

                if ($solicitudes->isEmpty()) {
                    throw new \RuntimeException('SIN_PENDIENTES');
                }

                foreach ($solicitudes as $sol) {
                    $item = DB::table('inventario')->where('id', $sol->item_id)->lockForUpdate()->first();
                    if (!$item || ($item->stock_actual - $sol->cantidad) < 0) {
                        throw new \RuntimeException('STOCK_INSUFICIENTE');
                    }
                    DB::table('inventario')->where('id', $item->id)->decrement('stock_actual', $sol->cantidad);
                    DB::table('solicitudes_repuestos')->where('id', $sol->id)->update([
                        'estado' => 'DESPACHADO',
                        'updated_at' => now()
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            $msg = $e->getMessage() === 'STOCK_INSUFICIENTE'
                ? "Stock insuficiente en Almac\u{00E9}n para despachar esta refacci\u{00F3}n."
                : 'La refacción ya fue despachada o no está aprobada.';
            return back()->with('error', $msg);
        }

        return back()->with('success', "Refacci\u{00F3}n ENTREGADA al T\u{00E9}cnico y stock descontado del Almac\u{00E9}n correctamente.");
    })->name('almacen.despachar');

    // REGRESAR HERRAMIENTA A ALMACÉN
    Route::post('/almacen/devolver/{id}', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'almacen'])) { return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Almacén.'); }
        DB::transaction(function () use ($id) {
            $prestamo = DB::table('prestamos_herramientas')
                ->where('id', $id)
                ->whereIn('estado', ['ENVIADO_TECNICO', 'EN_USO'])
                ->lockForUpdate()
                ->first();
            if ($prestamo) {
                DB::table('inventario')->where('id', $prestamo->item_id)->increment('stock_actual', $prestamo->cantidad);
                DB::table('prestamos_herramientas')->where('id', $id)->update([
                'estado' => 'DEVUELTO_FINALIZADO',
                'estado_devolucion' => request('estado_devolucion', 'bien'),
                'observaciones_devolucion' => request('observaciones_devolucion'),
                    'updated_at' => now()
                ]);
            }
        });
        return back()->with('success', 'Herramienta DEVUELTA al Almacén correctamente y stock restaurado.');
    })->name('almacen.devolver');

    // MÓDULO APROBACIONES ADMIN (PROTEGIDO SOLO PARA ADMIN)
    Route::get('/aprobaciones', function () use ($obtenerRolNormalizado) {
        $rol = $obtenerRolNormalizado();
        if (!in_array($rol, ['admin', 'administrador'])) {
            return redirect()->route('dashboard')->with('error', 'Acceso restringido solo para Administrador.');
        }

        $solicitudesRaw = DB::table('solicitudes_repuestos')
            ->join('orden_servicios', 'solicitudes_repuestos.orden_id', '=', 'orden_servicios.id')
            ->join('users', 'solicitudes_repuestos.tecnico_id', '=', 'users.id')
            ->join('inventario', 'solicitudes_repuestos.item_id', '=', 'inventario.id')
            ->where('solicitudes_repuestos.estado', 'PENDIENTE')
            ->select(
                'solicitudes_repuestos.orden_id',
                'orden_servicios.codigo_servicio',
                'users.name as tecnico_nombre',
                'inventario.nombre as item_nombre',
                'solicitudes_repuestos.cantidad'
            )
            ->get();

        $solicitudes = $solicitudesRaw->groupBy('orden_id')->map(function ($items) {
            $primero = $items->first();
            $listaItems = $items->map(function ($i) {
                return $i->item_nombre . ' (' . $i->cantidad . ' pzs)';
            })->implode(' + ');

            return (object) [
                'orden_id' => $primero->orden_id,
                'codigo_servicio' => $primero->codigo_servicio,
                'tecnico_nombre' => $primero->tecnico_nombre,
                'item_nombre' => $listaItems,
                'cantidad' => $items->sum('cantidad'),
                'estado' => 'PENDIENTE'
            ];
        })->values();

        $herramientasPendientes = DB::table('prestamos_herramientas')
            ->join('users', 'prestamos_herramientas.tecnico_id', '=', 'users.id')
            ->join('inventario', 'prestamos_herramientas.item_id', '=', 'inventario.id')
            ->where('prestamos_herramientas.estado', 'PENDIENTE_ADMIN')
            ->select('prestamos_herramientas.*', 'users.name as tecnico_nombre', 'inventario.nombre as herramienta_nombre')
            ->get();

        return view('aprobaciones.index', compact('solicitudes', 'herramientasPendientes'));
    })->name('aprobaciones.index');

    // APROBAR O RECHAZAR HERRAMIENTAS DESDE ADMIN
    Route::post('/aprobaciones/herramientas/aprobar/{id}', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador'])) { return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Administrador.'); }
        DB::table('prestamos_herramientas')->where('id', $id)->update([
            'estado' => 'AUTORIZADO_ADMIN',
            'updated_at' => now()
        ]);
        return back()->with('success', 'Petición de Herramienta APROBADA por el Administrador. Notificación enviada a Almacén.');
    })->name('aprobaciones.herramientas.aprobar');

    Route::post('/aprobaciones/herramientas/rechazar/{id}', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador'])) { return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Administrador.'); }
        DB::table('prestamos_herramientas')->where('id', $id)->update([
            'estado' => 'RECHAZADO',
            'updated_at' => now()
        ]);
        return back()->with('success', 'Petición de Herramienta RECHAZADA.');
    })->name('aprobaciones.herramientas.rechazar');

    // APROBAR REFACCIONES DESDE ADMIN
    Route::post('/aprobaciones/aprobar/{orden_id}', function ($orden_id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador'])) { return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Administrador.'); }
        $solicitudes = DB::table('solicitudes_repuestos')
            ->where('orden_id', $orden_id)
            ->where('estado', 'PENDIENTE')
            ->get();

        $aprobadas = 0;
        $sinStock = 0;
        foreach ($solicitudes as $sol) {
            $item = DB::table('inventario')->where('id', $sol->item_id)->first();
            if ($item && ($item->stock_actual - $sol->cantidad) >= 0) {
                DB::table('solicitudes_repuestos')->where('id', $sol->id)->update([
                    'estado' => 'APROBADO',
                    'updated_at' => now()
                ]);
                $aprobadas++;
            } else {
                $sinStock++;
            }
        }

        if ($aprobadas === 0 && $sinStock > 0) {
            return back()->with('error', 'No se pudo aprobar ninguna refacción porque no hay stock disponible en Almacén.');
        }
        if ($sinStock > 0) {
            return back()->with('success', "Se aprobaron {$aprobadas} refacción(es), pero {$sinStock} quedó(aron) pendiente(s) por falta de stock.");
        }

        return back()->with('success', "Refacciones APROBADAS por el Administrador. Notificaci\u{00F3}n enviada a Almac\u{00E9}n para despacho.");
    })->name('aprobaciones.aprobar');

    // RECHAZAR REFACCIONES DE UNA MISMA ORDEN
    Route::post('/aprobaciones/rechazar/{orden_id}', function ($orden_id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador'])) { return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Administrador.'); }
        DB::table('solicitudes_repuestos')
            ->where('orden_id', $orden_id)
            ->where('estado', 'PENDIENTE')
            ->update([
                'estado' => 'RECHAZADO',
                'updated_at' => now()
            ]);

        return back()->with('success', 'Solicitudes RECHAZADAS para esta orden.');
    })->name('aprobaciones.rechazar');

    // DESCARGA DE PDF - RECEPCIÓN (ENTRADA CON FOTOS GRANDES Y VERIFICACIÓN BASE64)
    Route::get('/recepcion/pdf/{id}', function ($id) use ($obtenerRolNormalizado) {
        $orden = DB::table('orden_servicios')
            ->leftJoin('equipos', 'orden_servicios.equipo_id', '=', 'equipos.id')
            ->leftJoin('clientes', 'equipos.cliente_id', '=', 'clientes.id')
            ->leftJoin('users as cliente_user', 'clientes.user_id', '=', 'cliente_user.id')
            ->select(
                'orden_servicios.*', 'equipos.cliente_id',
                'equipos.marca',
                'equipos.modelo',
                'equipos.numero_serie',
                'equipos.tipo_equipo',
                'cliente_user.name as cliente_nombre',
                'cliente_user.email as cliente_email',
                'cliente_user.telefono as cliente_telefono'
            )
            ->where('orden_servicios.id', $id)
            ->first();
        abort_if(!$orden, 404);
        $rolPdf = $obtenerRolNormalizado();
        if (!in_array($rolPdf, ['admin', 'administrador', 'recepcion', 'recepcionista', 'tecnico', 'almacen'])) {
            $clienteDuenoPdf = DB::table('clientes')->where('id', $orden->cliente_id)->first();
            abort_if(!$clienteDuenoPdf || (int)$clienteDuenoPdf->user_id !== (int)Auth::id(), 403);
        }

        $pdf = Pdf::loadView('pdf.recepcion', compact('orden'));
        return $pdf->download('Ticket_Recepcion_' . $orden->codigo_servicio . '.pdf');
    })->name('recepcion.pdf');

    // DESCARGA DE PDF - ENTREGA (SALIDA CON FOTOS DE TÉCNICO)
    Route::get('/entrega/pdf/{id}', function ($id) use ($obtenerRolNormalizado) {
        $orden = DB::table('orden_servicios')
            ->leftJoin('equipos', 'orden_servicios.equipo_id', '=', 'equipos.id')
            ->leftJoin('clientes', 'equipos.cliente_id', '=', 'clientes.id')
            ->leftJoin('users as cliente_user', 'clientes.user_id', '=', 'cliente_user.id')
            ->select(
                'orden_servicios.*', 'equipos.cliente_id',
                'equipos.marca',
                'equipos.modelo',
                'equipos.numero_serie',
                'equipos.tipo_equipo',
                'cliente_user.name as cliente_nombre',
                'cliente_user.email as cliente_email',
                'cliente_user.telefono as cliente_telefono'
            )
            ->where('orden_servicios.id', $id)
            ->first();
        abort_if(!$orden, 404);
        $rolPdf = $obtenerRolNormalizado();
        if (!in_array($rolPdf, ['admin', 'administrador', 'recepcion', 'recepcionista', 'tecnico', 'almacen'])) {
            $clienteDuenoPdf = DB::table('clientes')->where('id', $orden->cliente_id)->first();
            abort_if(!$clienteDuenoPdf || (int)$clienteDuenoPdf->user_id !== (int)Auth::id(), 403);
        }

        $refacciones = DB::table('solicitudes_repuestos')
            ->join('inventario', 'solicitudes_repuestos.item_id', '=', 'inventario.id')
            ->where('solicitudes_repuestos.orden_id', $id)
            ->whereIn('solicitudes_repuestos.estado', ['APROBADO', 'DESPACHADO'])
            ->select('inventario.nombre', 'solicitudes_repuestos.cantidad', 'inventario.precio_unitario')
            ->get();

        $garantia = DB::table('garantias')->where('orden_id', $id)->first();

        $pdf = Pdf::loadView('pdf.entrega', compact('orden', 'refacciones', 'garantia'));
        return $pdf->download('Nota_Entrega_' . $orden->codigo_servicio . '.pdf');
    })->name('entrega.pdf');

    // MÓDULOS DE RECEPCIÓN (REGISTRO / INGRESO DE NUEVA ORDEN)
    Route::get('/recepcion', function () use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'recepcion'])) { return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Recepción y Administrador.'); }
        $clientesExistentes = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->whereRaw('LOWER(roles.nombre) LIKE ?', ['%client%'])
            ->whereRaw('LOWER(roles.nombre) NOT IN (?, ?, ?, ?, ?)', ['admin', 'administrador', 'recepcion', 'tecnico', 'almacen'])
            ->where('users.email', 'not like', '%@soportec.com')
            ->select('users.id', 'users.name', 'users.email', 'users.telefono')
            ->distinct()
            ->orderBy('users.name', 'asc')
            ->get();

        return view('recepcion.index', compact('clientesExistentes'));
    })->name('recepcion.index');

    // GUARDADO DE RECEPCIÓN (CON VALIDACIÓN DE FECHA MÍNIMA)
    Route::post('/recepcion', function () use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'recepcion'])) { return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Recepción y Administrador.'); }
        try {
            request()->validate([
                'cliente_name' => 'required|string|max:255',
                'cliente_email' => 'required|email|max:255',
                'cliente_telefono' => 'required|string|max:25',
                'fecha_limite' => 'required|date',
                'falla_reportada' => 'required|string|max:5000',
            ]);

            $fechaLimite = request('fecha_limite');
            $hoy = date('Y-m-d');

            if ($fechaLimite < $hoy) {
                return back()->with('error', 'La fecha límite no puede ser anterior a la fecha actual (' . date('d/m/Y') . ').')->withInput();
            }

            $ordenId = DB::transaction(function () {
                $email = trim(strtolower(request('cliente_email')));
                $nombre = request('cliente_name');
                $telefono = request('cliente_telefono');

                $rol = DB::table('roles')->whereRaw('LOWER(nombre) = ?', ['cliente'])->first();
                $roleId = $rol ? $rol->id : 5;

                // 1. Vincular o crear usuario base
                $userCliente = DB::table('users')->where('email', $email)->first();

                if (!$userCliente) {
                    $userId = DB::table('users')->insertGetId([
                        'name' => $nombre,
                        'email' => $email,
                        'password' => Hash::make(Str::random(16)),
                        'role_id' => $roleId,
                        'telefono' => $telefono,
                        'activo' => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                } else {
                    $rolExistente = DB::table('roles')->where('id', $userCliente->role_id)->value('nombre');
                    if (strtolower((string)$rolExistente) !== 'cliente') {
                        throw new \RuntimeException('CORREO_PERSONAL_INTERNO');
                    }
                    $userId = $userCliente->id;

                    if (request('cliente_existente_flag') !== '1') {
                        DB::table('users')->where('id', $userId)->update([
                            'name' => $nombre,
                            'telefono' => $telefono,
                            'updated_at' => now()
                        ]);
                    }
                }

                // 2. Expediente en la tabla clientes
                $cliente = DB::table('clientes')->where('user_id', $userId)->first();
                $clienteId = $cliente ? $cliente->id : DB::table('clientes')->insertGetId([
                    'user_id' => $userId,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                // 3. Registrar o actualizar Equipo
                $numeroSerie = trim(request('numero_serie', 'SN-' . time()));
                $equipo = DB::table('equipos')->where('numero_serie', $numeroSerie)->first();
                
                if (!$equipo) {
                    $equipoId = DB::table('equipos')->insertGetId([
                        'cliente_id' => $clienteId,
                        'tipo_equipo' => request('tipo_equipo', 'Laptop'),
                        'marca' => request('marca', 'Genérica'),
                        'modelo' => request('modelo', 'Genérico'),
                        'numero_serie' => $numeroSerie,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                } else {
                    if ((int)$equipo->cliente_id !== (int)$clienteId) {
                        throw new \RuntimeException('EQUIPO_OTRO_CLIENTE');
                    }
                    $equipoId = $equipo->id;
                }

                // 4. Saneamiento de Tipo de Servicio
                $rawTipo = request('tipo_servicio', 'Diagnostico');
                if (str_contains(strtolower($rawTipo), 'reparac')) {
                    $tipoSaneado = 'Reparacion';
                } elseif (str_contains(strtolower($rawTipo), 'mantenim')) {
                    $tipoSaneado = 'Mantenimiento';
                } elseif (str_contains(strtolower($rawTipo), 'garant')) {
                    $tipoSaneado = 'Garantia';
                } else {
                    $tipoSaneado = 'Diagnostico';
                }

                // 5. Subida de Fotos
                $rutasFotosEquipo = [];
                if (request()->hasFile('fotos_equipo')) {
            request()->validate(['fotos_equipo.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120']);
                    foreach (request()->file('fotos_equipo') as $foto) {
                        $rutasFotosEquipo[] = $foto->store('recepcion/equipo', 'public');
                    }
                }

                $rutasFotosExtras = [];
                if (request()->hasFile('fotos_extras')) {
            request()->validate(['fotos_extras.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120']);
                    foreach (request()->file('fotos_extras') as $foto) {
                        $rutasFotosExtras[] = $foto->store('recepcion/extras', 'public');
                    }
                }

                $prioridad = request('prioridad', 'NORMAL');
                $codigoServicio = 'ST-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
                
                $falla = request('falla_reportada', 'Sin reporte') . 
                    "\n\n[PRIORIDAD]: " . $prioridad .
                    "\n[FECHA LÍMITE OFICIAL]: " . request('fecha_limite', date('Y-m-d'));

                return DB::table('orden_servicios')->insertGetId([
                    'codigo_servicio' => $codigoServicio,
                    'equipo_id' => $equipoId,
                    'recepcion_id' => Auth::id() ?? 1,
                    'tipo_servicio' => $tipoSaneado,
                    'falla_reportada' => $falla,
                    'fotos_recepcion' => json_encode([
                        'equipo' => $rutasFotosEquipo,
                        'extras' => $rutasFotosExtras
                    ]),
                    'prioridad' => $prioridad,
                    'estado' => 'Pendiente',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            });

            return redirect()->route('recepcion.imprimir', $ordenId);

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            if ($e->getMessage() === 'CORREO_PERSONAL_INTERNO') {
                return back()->with('error', 'El correo ingresado pertenece a una cuenta del personal interno.')->withInput();
            }
            if ($e->getMessage() === 'EQUIPO_OTRO_CLIENTE') {
                return back()->with('error', 'El número de serie ingresado ya está registrado a nombre de otro cliente.')->withInput();
            }
            return back()->with('error', 'Ocurrió un error al procesar la orden. Verifica los datos e intenta nuevamente.')->withInput();
        }
    })->name('recepcion.store');

    // CONCURRENCIA Y VER ORDEN EN DASHBOARD TÉCNICO
    Route::post('/ordenes/{id}/atender', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'tecnico'])) { abort(403); }
        $tomada = DB::table('orden_servicios')
            ->where('id', $id)
            ->whereNull('tecnico_id')
            ->update([
                'tecnico_id' => Auth::id(),
                'estado' => 'Pendiente',
                'updated_at' => now(),
            ]);

        if (!$tomada) {
            return back()->with('error', 'Esta orden ya fue reclamada por otro técnico o no existe.');
        }

        return back()->with('success', 'Has tomado la orden correctamente. Ya aparece en tu Banco Técnico para diagnosticar.');
    })->name('ordenes.atender');

    Route::get('/ordenes/{id}/ver', function ($id) use ($obtenerRolNormalizado) {
        $orden = DB::table('orden_servicios')
            ->leftJoin('equipos', 'orden_servicios.equipo_id', '=', 'equipos.id')
            ->leftJoin('clientes', 'equipos.cliente_id', '=', 'clientes.id')
            ->leftJoin('users as cliente_user', 'clientes.user_id', '=', 'cliente_user.id')
            ->select(
                'orden_servicios.*', 'equipos.cliente_id',
                'equipos.marca',
                'equipos.modelo',
                'equipos.numero_serie',
                'equipos.tipo_equipo',
                'cliente_user.name as cliente_nombre',
                'cliente_user.email as cliente_email',
                'cliente_user.telefono as cliente_telefono'
            )
            ->where('orden_servicios.id', $id)
            ->first();

        if (!$orden) {
            abort(404);
        }
        $rolVer = $obtenerRolNormalizado();
        if (str_contains($rolVer, 'client') && (int)DB::table('clientes')->where('id', $orden->cliente_id)->value('user_id') !== (int)Auth::id()) {
            abort(403, 'No tienes permiso para consultar órdenes de otro cliente.');
        }
        return view('recepcion.ver_orden', compact('orden'));
    })->name('ordenes.show');

    // MÓDULO BANCO TÉCNICO - TABLA PRINCIPAL (PROTEGIDO PARA ADMIN Y TÉCNICO)
    Route::get('/banco-tecnico', function () use ($obtenerRolNormalizado) {
        $rol = $obtenerRolNormalizado();
        if (!in_array($rol, ['admin', 'administrador', 'tecnico'])) {
            return redirect()->route('dashboard')->with('error', 'Acceso restringido al Banco Técnico.');
        }

        $query = DB::table('orden_servicios')
            ->leftJoin('equipos', 'orden_servicios.equipo_id', '=', 'equipos.id')
            ->select('orden_servicios.*', 'equipos.cliente_id', 'equipos.marca', 'equipos.modelo', 'equipos.numero_serie')
            ->orderBy('orden_servicios.id', 'desc');

        if ($rol === 'tecnico') {
            $query->where('orden_servicios.tecnico_id', Auth::id());
        }

        $ordenes = $query->get();

        return view('banco.index', compact('ordenes'));
    })->name('banco.index');

    // PETICIÓN Y CONTROL DE HERRAMIENTAS
    Route::get('/banco-tecnico/herramientas', function () use ($obtenerRolNormalizado) {
        $rol = $obtenerRolNormalizado();
        if (!in_array($rol, ['admin', 'administrador', 'tecnico'])) {
            return redirect()->route('dashboard')->with('error', 'Acceso restringido.');
        }

        $catHerramientas = DB::table('inventario')->where('tipo', 'herramienta')->get();
        
        $misPrestamos = DB::table('prestamos_herramientas')
            ->join('inventario', 'prestamos_herramientas.item_id', '=', 'inventario.id')
            ->where('prestamos_herramientas.tecnico_id', Auth::id())
            ->whereIn('prestamos_herramientas.estado', ['PENDIENTE_ADMIN', 'AUTORIZADO_ADMIN', 'ENVIADO_TECNICO', 'EN_USO'])
            ->select('prestamos_herramientas.*', 'inventario.nombre as herramienta_nombre')
            ->orderBy('prestamos_herramientas.id', 'desc')
            ->get();

        $misRefacciones = DB::table('solicitudes_repuestos')
            ->join('inventario', 'solicitudes_repuestos.item_id', '=', 'inventario.id')
            ->leftJoin('orden_servicios', 'solicitudes_repuestos.orden_id', '=', 'orden_servicios.id')
            ->where('solicitudes_repuestos.tecnico_id', Auth::id())
            ->whereNotIn('solicitudes_repuestos.estado', ['RECHAZADO', 'CANCELADO', 'RECIBIDO_CONSUMO'])
            ->select(
                'solicitudes_repuestos.*',
                'inventario.nombre as refaccion_nombre',
                'orden_servicios.codigo_servicio'
            )
            ->orderBy('solicitudes_repuestos.id', 'desc')
            ->get();

        return view('banco.herramientas', compact('catHerramientas', 'misPrestamos', 'misRefacciones'));
    })->name('banco.herramientas');

    Route::post('/banco-tecnico/herramientas/solicitar', function () use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'tecnico'])) { abort(403); }
        $items = request('items_id', []);
        $cantidades = request('cantidades', []);

        if (is_array($items) && count($items) > 0) {
            $solicitados = 0;
            foreach ($items as $index => $itemId) {
                if ($itemId) {
                    $qty = intval($cantidades[$index] ?? 1);
                    DB::table('prestamos_herramientas')->insert([
                        'orden_id' => 0,
                        'tecnico_id' => Auth::id(),
                        'item_id' => $itemId,
                        'cantidad' => $qty,
                        'estado' => 'PENDIENTE_ADMIN',
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    $solicitados++;
                }
            }

            if ($solicitados > 0) {
                return back()->with('success', 'Se enviaron ' . $solicitados . ' solicitud(es) de herramientas al Administrador correctamente.');
            }
        }

        return back()->with('error', 'Por favor seleccione al menos una herramienta válida.');
    })->name('banco.herramientas.solicitar');

    Route::post('/banco-tecnico/herramientas/recibir/{id}', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'tecnico'])) { abort(403); }
        $updatedHerr = DB::table('prestamos_herramientas')
            ->where('id', $id)
            ->where('tecnico_id', Auth::id())
            ->where('estado', 'ENVIADO_TECNICO')
            ->update([
                'estado' => 'EN_USO',
                'updated_at' => now()
            ]);
        if (!$updatedHerr) {
            return back()->with('error', 'Esta herramienta aún no ha sido enviada por Almacén o ya fue recibida.');
        }
        return back()->with('success', '¡Herramientas recibidas! Ahora las tienes en uso.');
    })->name('banco.herramientas.recibir');

    Route::post('/banco-tecnico/refacciones/recibir/{id}', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'tecnico'])) { abort(403); }
        $updatedRef = DB::table('solicitudes_repuestos')
            ->where('id', $id)
            ->where('tecnico_id', Auth::id())
            ->whereIn('estado', ['PENDIENTE', 'APROBADO', 'ENVIADO_TECNICO', 'DESPACHADO'])
            ->update([
                'estado' => 'RECIBIDO_CONSUMO',
                'updated_at' => now()
            ]);
        if (!$updatedRef) {
            return back()->with('error', 'Esta refacción ya fue recibida o no está disponible.');
        }
        return back()->with('success', '¡Refacción recibida! Queda registrada para consumo en la orden (no se devuelve).');
    })->name('banco.refacciones.recibir');

    Route::post('/banco-tecnico/herramientas/devolver/{id}', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'tecnico'])) { abort(403); }
        $prestamo = DB::table('prestamos_herramientas')->where('id', $id)->where('tecnico_id', Auth::id())->first();
        if ($prestamo && $prestamo->estado === 'EN_USO') {
            $estadoDev = request('estado_devolucion', 'bien');
            $mapaNivel = ['bien' => 'lleno', 'medio' => 'medio', 'vacio' => 'vacio'];
            $nuevoNivel = $mapaNivel[$estadoDev] ?? 'lleno';

            DB::table('inventario')->where('id', $prestamo->item_id)->increment('stock_actual', $prestamo->cantidad);

            if (!empty($prestamo->herramienta_id)) {
                DB::table('herramientas')->where('id', $prestamo->herramienta_id)->update([
                    'estado_inventario' => $estadoDev === 'vacio' ? 'agotado' : 'disponible',
                    'nivel_actual' => $nuevoNivel,
                    'stock_disponible' => $estadoDev === 'vacio' ? 0 : 1,
                    'updated_at' => now()
                ]);
            }

            DB::table('prestamos_herramientas')->where('id', $id)->update([
                'estado' => 'DEVUELTO_FINALIZADO',
                'estado_devolucion' => $estadoDev,
                'observaciones_devolucion' => request('observaciones_devolucion'),
                'updated_at' => now()
            ]);
            return back()->with('success', 'Herramientas DEVUELTAS al Almacén correctamente.');
        }
        return back()->with('error', 'No se puede regresar esta herramienta hasta que haya sido recibida.');
    })->name('banco.herramientas.devolver');

    // VISTA DIAGNÓSTICO TÉCNICO
    Route::get('/banco-tecnico/diagnosticar/{id}', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'tecnico'])) { abort(403, 'Acceso exclusivo para personal técnico.'); }
        
        $orden = DB::table('orden_servicios')
            ->leftJoin('equipos', 'orden_servicios.equipo_id', '=', 'equipos.id')
            ->select('orden_servicios.*', 'equipos.cliente_id', 'equipos.marca', 'equipos.modelo', 'equipos.numero_serie')
            ->where('orden_servicios.id', $id)
            ->first();

        $inventario = DB::table('inventario')->where('tipo', '!=', 'herramienta')->get();

        if ($orden && !$orden->tecnico_id && $obtenerRolNormalizado() === 'tecnico') {
            DB::table('orden_servicios')->where('id', $id)->update(['tecnico_id' => Auth::id()]);
        }

        return view('banco.diagnostico', compact('orden', 'inventario'));
    })->name('banco.diagnosticar');

    // GUARDAR COTIZACIÓN DE BANCO TÉCNICO
    Route::post('/banco-tecnico/cotizar/{id}', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'tecnico'])) { abort(403, 'Acceso exclusivo para personal técnico.'); }
        
        $ordenCheck = DB::table('orden_servicios')->where('id', $id)->first();
        abort_if(!$ordenCheck, 404);
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador']) && (int)$ordenCheck->tecnico_id !== (int)Auth::id()) {
            abort(403, 'Esta orden está asignada a otro técnico.');
        }

        request()->validate([
            'costo_mano_obra' => 'required|numeric|min:0|max:999999',
            'diagnostico_tecnico' => 'required|string|max:5000',
        ]);

        $manoObra = max(0, floatval(request('costo_mano_obra', 0)));
        $refaccionesCosto = 0.0;
        
        $items = request('items_id', []);
        $cantidades = request('cantidades_items', []);

        DB::table('solicitudes_repuestos')->where('orden_id', $id)->where('estado', 'PENDIENTE')->delete();

        if (is_array($items) && count($items) > 0) {
            foreach ($items as $index => $itemId) {
                if ($itemId) {
                    $qty = max(1, intval($cantidades[$index] ?? 1));
                    $invItem = DB::table('inventario')->where('id', (int)$itemId)->first();
                    if ($invItem) {
                        $refaccionesCosto += floatval($invItem->precio_unitario) * $qty;
                        DB::table('solicitudes_repuestos')->insert([
                            'orden_id' => $id,
                            'tecnico_id' => Auth::id(),
                            'item_id' => $invItem->id,
                            'cantidad' => $qty,
                            'estado' => 'PENDIENTE',
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }
                }
            }
        } elseif (request('item_id')) {
            $qty = max(1, intval(request('cantidad_item', 1)));
            $invItem = DB::table('inventario')->where('id', (int)request('item_id'))->first();
            if ($invItem) {
                $refaccionesCosto += floatval($invItem->precio_unitario) * $qty;
                DB::table('solicitudes_repuestos')->insert([
                    'orden_id' => $id,
                    'tecnico_id' => Auth::id(),
                    'item_id' => $invItem->id,
                    'cantidad' => $qty,
                    'estado' => 'PENDIENTE',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        // Guardar evidencias fotogr?ficas subidas por el t?cnico
        $rutasFotosDiagnostico = [];
        if (request()->hasFile('fotos_diagnostico')) {
            request()->validate(['fotos_diagnostico.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120']);
            foreach (request()->file('fotos_diagnostico') as $foto) {
                $rutasFotosDiagnostico[] = $foto->store('diagnostico', 'public');
            }
        }

        $ordenActual = DB::table('orden_servicios')->where('id', $id)->first();
        $equipoActual = $ordenActual ? DB::table('equipos')->where('id', $ordenActual->equipo_id)->first() : null;

        // Verificar lealtad: m?s de 5 reparaciones previas completadas (a partir del 6to servicio -> 15% dcto)
        $reparacionesPrevias = 0;
        if ($equipoActual && $equipoActual->cliente_id) {
            $reparacionesPrevias = DB::table('orden_servicios')
                ->join('equipos', 'orden_servicios.equipo_id', '=', 'equipos.id')
                ->where('equipos.cliente_id', $equipoActual->cliente_id)
                ->where('orden_servicios.id', '!=', $id)
                ->whereIn('orden_servicios.estado', ['Entregado', 'ENTREGADO', 'Terminado', 'TERMINADO'])
                ->count();
        }

        $subtotal = $manoObra + $refaccionesCosto;
        $descuentoPorcentaje = ($reparacionesPrevias >= 5) ? 15.00 : 0.00;
        $descuentoMonto = round($subtotal * ($descuentoPorcentaje / 100), 2);
        $total = max(0, $subtotal - $descuentoMonto);

        $observacionesTaller = trim(request('observaciones_taller', ''));
        $diagnosticoTecnico = trim(request('diagnostico_tecnico', ''));

        $fallaConDiag = ($ordenActual->falla_reportada ?? '') . "\n\n[DIAGN\u{00D3}STICO T\u{00C9}CNICO]: " . $diagnosticoTecnico;
        if ($observacionesTaller !== '') {
            $fallaConDiag .= "\n\n[OBSERVACIONES T\u{00C9}CNICOS]: " . $observacionesTaller;
        }
        if ($descuentoPorcentaje > 0) {
            $fallaConDiag .= "\n\n[BENEFICIO FIDELIDAD]: Descuento del 15% aplicado autom\u{00E1}ticamente (-$" . number_format($descuentoMonto, 2) . " MXN) por cliente frecuente ({$reparacionesPrevias} servicios previos).";
        }

        $datosUpdate = [
            'estado' => 'Cotizado',
            'diagnostico' => $diagnosticoTecnico,
            'falla_reportada' => $fallaConDiag,
            'observaciones_taller' => $observacionesTaller,
            'costo_mano_obra' => $manoObra,
            'costo_refacciones' => $refaccionesCosto,
            'descuento_porcentaje' => $descuentoPorcentaje,
            'descuento_monto' => $descuentoMonto,
            'costo_total' => $total,
            'anticipo' => round($total * 0.50, 2),
            'updated_at' => now(),
        ];

        if (count($rutasFotosDiagnostico) > 0) {
            $datosUpdate['fotos_diagnostico'] = json_encode($rutasFotosDiagnostico);
        }

        DB::table('orden_servicios')->where('id', $id)->update($datosUpdate);

        $msgExito = ($descuentoPorcentaje > 0)
            ? "Cotizaci\u{00F3}n enviada con DESCUENTO FIDELIDAD DEL 15% aplicado autom\u{00E1}ticamente."
            : "Cotizaci\u{00F3}n, observaciones y evidencias guardadas y enviadas al Cliente exitosamente.";

        return redirect()->route('banco.index')->with('success', $msgExito);
    })->name('banco.cotizar');

    // TÉCNICO SUBE FOTOS DE SALIDA DESDE BANCO TÉCNICO
    Route::post('/banco-tecnico/subir-fotos/{id}', function ($id) use ($obtenerRolNormalizado) {
        $ordenProp = DB::table('orden_servicios')->where('id', $id)->first();
        abort_if(!$ordenProp, 404);
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador']) && (int)$ordenProp->tecnico_id !== (int)Auth::id()) {
            abort(403, 'Esta orden está asignada a otro técnico.');
        }
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'tecnico'])) { abort(403, 'Acceso exclusivo para personal técnico.'); }
        
        $rutasFotosEntrega = [];
        if (request()->hasFile('fotos_entrega')) {
            request()->validate(['fotos_entrega.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120']);
            foreach (request()->file('fotos_entrega') as $foto) {
                $path = $foto->store('entrega', 'public');
                $rutasFotosEntrega[] = $path;
            }
            DB::table('orden_servicios')->where('id', $id)->update([
                'fotos_entrega' => json_encode($rutasFotosEntrega),
                'updated_at' => now()
            ]);
            return back()->with('success', 'Evidencias fotográficas del equipo reparado subidas correctamente.');
        }
        return back()->with('error', 'Debes seleccionar al menos una imagen.');
    })->name('banco.subirFotosEntrega');

    // TÉCNICO MARCA COMO TERMINADO
    Route::post('/banco-tecnico/finalizar/{id}', function ($id) use ($obtenerRolNormalizado) {
        $ordenProp = DB::table('orden_servicios')->where('id', $id)->first();
        abort_if(!$ordenProp, 404);
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador']) && (int)$ordenProp->tecnico_id !== (int)Auth::id()) {
            abort(403, 'Esta orden está asignada a otro técnico.');
        }
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'tecnico'])) { abort(403, 'Acceso exclusivo para personal técnico.'); }
        
        DB::table('orden_servicios')->where('id', $id)->update([
            'estado' => 'Terminado',
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Orden marcada como TERMINADA exitosamente.');
    })->name('banco.finalizar');

    // MÓDULO COTIZACIONES & LISTADO
    Route::get('/cotizaciones', function () use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'recepcion'])) { return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Recepción y Administrador.'); }
        $cotizaciones = DB::table('orden_servicios')
            ->leftJoin('equipos', 'orden_servicios.equipo_id', '=', 'equipos.id')
            ->leftJoin('clientes', 'equipos.cliente_id', '=', 'clientes.id')
            ->leftJoin('users as cliente_user', 'clientes.user_id', '=', 'cliente_user.id')
            ->select(
                'orden_servicios.*', 'equipos.cliente_id',
                'equipos.marca',
                'equipos.modelo',
                'equipos.numero_serie',
                'equipos.tipo_equipo',
                'cliente_user.name as cliente_nombre'
            )
            ->orderBy('orden_servicios.id', 'desc')
            ->paginate(10)->withQueryString();

        return view('cotizaciones.index', compact('cotizaciones'));
    })->name('cotizaciones.index');

    Route::get('/cotizaciones/revisar/{id}', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'recepcion'])) { return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Recepción y Administrador.'); }
        $orden = DB::table('orden_servicios')
            ->leftJoin('equipos', 'orden_servicios.equipo_id', '=', 'equipos.id')
            ->leftJoin('clientes', 'equipos.cliente_id', '=', 'clientes.id')
            ->leftJoin('users as cliente_user', 'clientes.user_id', '=', 'cliente_user.id')
            ->select(
                'orden_servicios.*', 'equipos.cliente_id',
                'equipos.marca',
                'equipos.modelo',
                'equipos.numero_serie',
                'equipos.tipo_equipo',
                'cliente_user.name as cliente_nombre',
                'cliente_user.email as cliente_email',
                'cliente_user.telefono as cliente_telefono'
            )
            ->where('orden_servicios.id', $id)
            ->first();

        return view('cotizaciones.show', compact('orden'));
    })->name('cotizaciones.show');

    // RECEPCIÓN COBRA ANTICIPO
    Route::post('/recepcion/cobrar-anticipo/{id}', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'recepcion'])) { return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Recepción y Administrador.'); }
        DB::table('orden_servicios')->where('id', $id)->update([
            'estado' => 'En_Proceso',
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Anticipo del 50% registrado.');
    })->name('recepcion.cobrar');

    // RECEPCIÓN LIQUIDA Y ENTREGA EL EQUIPO AL CLIENTE
    Route::post('/recepcion/entregar/{id}', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'recepcion'])) { return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Recepción y Administrador.'); }
        $ordenCheckEnt = DB::table('orden_servicios')->where('id', $id)->first();
        if (!$ordenCheckEnt || strtolower($ordenCheckEnt->estado) !== 'terminado') {
            return back()->with('error', 'Solo se pueden liquidar y entregar equipos cuyo servicio esté marcado como Terminado.');
        }
        DB::table('orden_servicios')->where('id', $id)->update([
            'estado' => 'Entregado',
            'updated_at' => now(),
        ]);

        $orden = DB::table('orden_servicios')->where('id', $id)->first();
        $equipo = $orden ? DB::table('equipos')->where('id', $orden->equipo_id)->first() : null;
        $yaTieneGarantia = DB::table('garantias')->where('orden_id', $id)->first();

        if ($orden && !$yaTieneGarantia) {
            $inicio = date('Y-m-d');
            $fin = date('Y-m-d', strtotime('+90 days'));
            DB::table('garantias')->insert([
                'folio' => 'GAR-' . date('Y') . '-' . str_pad($orden->id, 4, '0', STR_PAD_LEFT),
                'orden_id' => $orden->id,
                'cliente_id' => $equipo->cliente_id ?? null,
                'equipo_id' => $orden->equipo_id,
                'dias_garantia' => 90,
                'fecha_inicio' => $inicio,
                'fecha_fin' => $fin,
                'estado' => 'ACTIVA',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', "Pago liquidado, equipo ENTREGADO y P\u{00F3}liza de Garant\u{00ED}a de 90 d\u{00ED}as activada.");
    })->name('recepcion.entregar');

    // M?DULO DE GARANT?AS (RECEPCI?N, T?CNICO Y ADMIN)
    Route::get('/garantias', function () use ($obtenerRolNormalizado) {
        $rol = $obtenerRolNormalizado();
        if (!in_array($rol, ['admin', 'administrador', 'recepcion', 'tecnico'])) {
            return redirect()->route('dashboard')->with('error', 'Acceso restringido al m\u{00F3}dulo de Garant\u{00ED}as.');
        }

        $q = trim(request('q', ''));
        $query = DB::table('garantias')
            ->leftJoin('orden_servicios', 'garantias.orden_id', '=', 'orden_servicios.id')
            ->leftJoin('equipos', 'garantias.equipo_id', '=', 'equipos.id')
            ->leftJoin('clientes', 'garantias.cliente_id', '=', 'clientes.id')
            ->leftJoin('users as cliente_user', 'clientes.user_id', '=', 'cliente_user.id')
            ->select(
                'garantias.*',
                'orden_servicios.codigo_servicio',
                'orden_servicios.costo_total',
                'equipos.tipo_equipo',
                'equipos.marca',
                'equipos.modelo',
                'equipos.numero_serie',
                'cliente_user.name as cliente_nombre',
                'cliente_user.telefono as cliente_telefono'
            )
            ->orderBy('garantias.id', 'desc');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('garantias.folio', 'like', "%{$q}%")
                    ->orWhere('orden_servicios.codigo_servicio', 'like', "%{$q}%")
                    ->orWhere('equipos.numero_serie', 'like', "%{$q}%")
                    ->orWhere('cliente_user.name', 'like', "%{$q}%");
            });
        }

        $garantias = $query->get();
        return view('garantias.index', compact('garantias', 'q'));
    })->name('garantias.index');

    Route::post('/garantias/{id}/reclamar', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'recepcion', 'tecnico'])) { abort(403, 'Acceso exclusivo para personal autorizado.'); }
        
        $garantia = DB::table('garantias')->where('id', $id)->first();
        if (!$garantia) {
            return back()->with('error', 'P\u{00F3}liza de garant\u{00ED}a no encontrada.');
        }
        if (date('Y-m-d') > $garantia->fecha_fin) {
            DB::table('garantias')->where('id', $id)->update(['estado' => 'VENCIDA', 'updated_at' => now()]);
            return back()->with('error', 'La p\u{00F3}liza de garant\u{00ED}a ya se encuentra VENCIDA.');
        }

        $motivo = trim(request('motivo_reclamo', 'Reingreso por garant\u{00ED}a de servicio'));
        DB::table('garantias')->where('id', $id)->update([
            'estado' => 'RECLAMADA',
            'motivo_reclamo' => $motivo,
            'updated_at' => now(),
        ]);

        // Reingresar la orden a Banco T?cnico sin costo adicional
        $orden = DB::table('orden_servicios')->where('id', $garantia->orden_id)->first();
        if ($orden) {
            $notaGar = ($orden->falla_reportada ?? '') . "\n\n[RECLAMO DE GARANT\u{00CD}A " . date('Y-m-d H:i') . " - {$garantia->folio}]: " . $motivo;
            DB::table('orden_servicios')->where('id', $orden->id)->update([
                'estado' => 'En_Proceso',
                'falla_reportada' => $notaGar,
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', "Reclamo de garant\u{00ED}a registrado ({$garantia->folio}) y equipo reasignado a Banco T\u{00E9}cnico.");
    })->name('garantias.reclamar');

    Route::post('/garantias/{id}/resolver', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador', 'recepcion', 'tecnico'])) { abort(403, 'Acceso exclusivo para personal autorizado.'); }
        
        $garantia = DB::table('garantias')->where('id', $id)->first();
        if (!$garantia || $garantia->estado !== 'RECLAMADA') {
            return back()->with('error', 'La póliza no existe o no tiene un reclamo activo.');
        }

        $resolucion = trim(request('resolucion', 'Equipo verificado y re-entregado bajo garant\u{00ED}a'));
        $historialRes = trim(($garantia->resolucion ? $garantia->resolucion . "\n" : '') . '[' . date('Y-m-d H:i') . '] ' . $resolucion);
        DB::table('garantias')->where('id', $id)->update([
            'estado' => 'ACTIVA',
            'resolucion' => $historialRes,
            'updated_at' => now(),
        ]);

        DB::table('orden_servicios')->where('id', $garantia->orden_id)->update([
            'estado' => 'Entregado',
            'updated_at' => now(),
        ]);

        return back()->with('success', "Reclamo de garant\u{00ED}a cerrado y equipo re-entregado al cliente.");
    })->name('garantias.resolver');

    // ------------------------------------------------------------------------
    // RUTAS ADMINISTRADOR (PROTEGIDAS SOLO PARA ADMIN)
    // ------------------------------------------------------------------------
    Route::get('/admin/usuarios/crear', function () use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador'])) {
            return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Administrador.');
        }
        return app(AdminUserController::class)->create();
    })->name('admin.users.create');

    Route::post('/admin/usuarios', function (\Illuminate\Http\Request $request) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador'])) {
            return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Administrador.');
        }
        return app(AdminUserController::class)->store($request);
    })->name('admin.users.store');
    
    // GESTIÓN DE PERSONAL / CUENTAS ACTIVAS (TOGGLE ALTA/BAJA)
    Route::get('/admin/personal', function () use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador'])) {
            return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Administrador.');
        }
        return app(AdminUserController::class)->personal();
    })->name('admin.personal');

    Route::patch('/admin/personal/{id}/toggle', function ($id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador'])) {
            return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Administrador.');
        }
        return app(AdminUserController::class)->toggleEstado($id);
    })->name('admin.personal.toggle');

    Route::patch('/admin/personal/{id}/rol', function (\Illuminate\Http\Request $request, $id) use ($obtenerRolNormalizado) {
        if (!in_array($obtenerRolNormalizado(), ['admin', 'administrador'])) {
            return redirect()->route('dashboard')->with('error', 'Acceso exclusivo para Administrador.');
        }
        return app(AdminUserController::class)->cambiarRol($request, $id);
    })->name('admin.personal.rol');

    // RUTAS DE PERFIL GENERAL
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // PERFIL DE PERSONAL INTERNO (ADMIN, RECEPCIÓN, TÉCNICO, ALMACÉN)
    Route::get('/perfil', function () {
        return view('perfil.index');
    })->name('perfil.index');

    Route::put('/perfil', function (\Illuminate\Http\Request $request) {
        $user = \Illuminate\Support\Facades\Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', \Illuminate\Validation\Rule::unique('users', 'email')->ignore($user->id)],
            'telefono' => ['required', 'digits:10'],
        ], [
            'name.required' => 'El nombre completo es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un formato de correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado por otro usuario en el sistema.',
            'telefono.required' => 'El número telefónico es obligatorio.',
            'telefono.digits' => 'El número telefónico debe contener exactamente 10 dígitos numéricos.',
        ]);

        \Illuminate\Support\Facades\DB::table('users')
            ->where('id', $user->id)
            ->update([
                'name' => trim($validated['name']),
                'email' => trim($validated['email']),
                'telefono' => $validated['telefono'],
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Tus datos personales (nombre, correo y teléfono) se actualizaron correctamente.');
    })->name('perfil.update');

    // CAMBIO DE CONTRASEÑA DESDE EL PERFIL (TODOS LOS ROLES)
    Route::put('/perfil/password', function (\Illuminate\Http\Request $request) {
        $user = \Illuminate\Support\Facades\Auth::user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Debes ingresar tu contraseña actual.',
            'password.required' => 'Debes ingresar una nueva contraseña.',
            'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres (puedes combinar letras, números y signos).',
            'password.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
        ]);

        if (!\Illuminate\Support\Facades\Hash::check($request->input('current_password'), $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual ingresada es incorrecta.']);
        }

        \Illuminate\Support\Facades\DB::table('users')
            ->where('id', $user->id)
            ->update([
                'password' => \Illuminate\Support\Facades\Hash::make($request->input('password')),
                'updated_at' => now(),
            ]);

        return back()->with('success', '¡Tu contraseña ha sido actualizada exitosamente!');
    })->name('perfil.password.update');
});

require __DIR__.'/auth.php';

// Módulo de Herramientas y Consumibles (Trazabilidad, Devoluciones y Bajas)
Route::middleware(['auth'])->group(function () {
    // Vista del Técnico
    Route::get('/herramientas', [\App\Http\Controllers\HerramientaController::class, 'indexTecnico'])->name('herramientas.index');
    Route::post('/herramientas/solicitar', [\App\Http\Controllers\HerramientaController::class, 'solicitar'])->name('herramientas.solicitar');
    Route::post('/herramientas/devolver/{prestamo}', [\App\Http\Controllers\HerramientaController::class, 'devolver'])->name('herramientas.devolver');

    // Vista de Almacén / Admin
    Route::get('/almacen/herramientas', [\App\Http\Controllers\HerramientaController::class, 'historialAlmacen'])->name('almacen.herramientas');
    Route::post('/almacen/herramientas/{herramienta}/baja', [\App\Http\Controllers\HerramientaController::class, 'darDeBaja'])->name('almacen.herramientas.baja');
});