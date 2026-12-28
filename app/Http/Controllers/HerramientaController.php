<?php

namespace App\Http\Controllers;

use App\Models\Herramienta;
use App\Models\PrestamoHerramienta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HerramientaController extends Controller
{
    /**
     * Vista del Técnico: Catálogo agrupado (Nombre + Marca + Modelo) y sus préstamos activos.
     */
    public function indexTecnico()
    {
        $catalogo = Herramienta::query()
            ->where('estado_inventario', 'disponible')
            ->select(
                'nombre',
                'marca',
                'modelo',
                'tipo',
                DB::raw('COUNT(*) as disponibles')
            )
            ->groupBy('nombre', 'marca', 'modelo', 'tipo')
            ->orderBy('nombre')
            ->get();

        $misPrestamos = PrestamoHerramienta::with('herramienta')
            ->where('tecnico_id', auth()->id())
            ->activos()
            ->latest('fecha_prestamo')
            ->get();

        return view('herramientas.index', compact('catalogo', 'misPrestamos'));
    }

    /**
     * Asigna una unidad física única usando bloqueo pesimista (lockForUpdate)
     * para evitar que dos técnicos reciban el mismo número de serie al mismo tiempo.
     */
    public function solicitar(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'marca'  => 'required|string|max:255',
            'modelo' => 'nullable|string|max:255',
        ]);

        try {
            $asignada = DB::transaction(function () use ($validated) {
                $herramienta = Herramienta::query()
                    ->where('nombre', $validated['nombre'])
                    ->where('marca', $validated['marca'])
                    ->when(
                        !empty($validated['modelo']),
                        fn ($q) => $q->where('modelo', $validated['modelo']),
                        fn ($q) => $q->whereNull('modelo')
                    )
                    ->where('estado_inventario', 'disponible')
                    ->orderByRaw("FIELD(nivel_actual, 'medio', 'lleno', 'desgaste', 'bueno')")
                    ->lockForUpdate()
                    ->first();

                if (! $herramienta) {
                    throw new \RuntimeException('No hay unidades disponibles de esta herramienta en este momento.');
                }

                $herramienta->update([
                    'estado_inventario' => 'prestada',
                    'stock_disponible'  => max(0, $herramienta->stock_disponible - 1),
                ]);

                PrestamoHerramienta::create([
                    'herramienta_id'    => $herramienta->id,
                    'tecnico_id'        => auth()->id(),
                    'cantidad_prestada' => 1,
                    'estado_prestamo'   => 'Entregado',
                    'estado_entrega'    => $herramienta->nivel_actual,
                    'fecha_prestamo'    => now(),
                ]);

                return $herramienta;
            });

            return back()->with(
                'success',
                "Se te asignó {$asignada->nombre} ({$asignada->marca}) — Serie/ID: {$asignada->numero_serie}"
            );
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * El técnico devuelve la herramienta indicando el estado con botones.
     */
    public function devolver(Request $request, PrestamoHerramienta $prestamo)
    {
        abort_unless($prestamo->tecnico_id === auth()->id(), 403);

        $validated = $request->validate([
            'estado_devolucion' => 'required|in:lleno,medio,vacio,bueno,desgaste,danada',
            'observaciones'     => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($prestamo, $validated) {
            $prestamo->update([
                'estado_prestamo'   => 'Devuelto',
                'estado_devolucion' => $validated['estado_devolucion'],
                'observaciones'     => $validated['observaciones'] ?? null,
                'fecha_devolucion'  => now(),
            ]);

            $herramienta = Herramienta::lockForUpdate()->findOrFail($prestamo->herramienta_id);
            $herramienta->update([
                'nivel_actual'      => $validated['estado_devolucion'],
                'estado_inventario' => 'disponible',
                'stock_disponible'  => min($herramienta->stock_total ?: 1, $herramienta->stock_disponible + 1),
            ]);
        });

        return back()->with('success', 'Herramienta devuelta correctamente y registrada en el historial de Almacén.');
    }

    /**
     * Vista de Almacén: Historial de devoluciones e Historial de bajas.
     */
    public function historialAlmacen()
    {
        $devoluciones = PrestamoHerramienta::with(['herramienta', 'tecnico'])
            ->devueltos()
            ->latest('fecha_devolucion')
            ->paginate(20, ['*'], 'dev_page');

        $bajas = Herramienta::with('dadaDeBajaPor')
            ->dadasDeBaja()
            ->latest('fecha_baja')
            ->paginate(20, ['*'], 'baja_page');

        return view('almacen.herramientas', compact('devoluciones', 'bajas'));
    }

    /**
     * Almacén da de baja lógica una unidad física (deja de aparecer a técnicos, conserva historial).
     */
    public function darDeBaja(Request $request, Herramienta $herramienta)
    {
        $validated = $request->validate([
            'motivo_baja' => 'required|string|max:500',
        ]);

        $herramienta->update([
            'estado_inventario' => 'baja',
            'stock_disponible'  => 0,
            'motivo_baja'       => $validated['motivo_baja'],
            'baja_por_id'       => auth()->id(),
            'fecha_baja'        => now(),
        ]);

        return back()->with('success', "La unidad {$herramienta->numero_serie} fue dada de baja y ya no aparecerá para los técnicos.");
    }
}