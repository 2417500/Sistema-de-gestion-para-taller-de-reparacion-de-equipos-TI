<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Herramienta extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'marca',
        'modelo',
        'numero_serie',
        'tipo',
        'estado_inventario',
        'nivel_actual',
        'stock_total',
        'stock_disponible',
        'motivo_baja',
        'baja_por_id',
        'fecha_baja',
    ];

    protected function casts(): array
    {
        return [
            'stock_total' => 'integer',
            'stock_disponible' => 'integer',
            'fecha_baja' => 'datetime',
        ];
    }

    public function prestamos()
    {
        return $this->hasMany(PrestamoHerramienta::class, 'herramienta_id');
    }

    public function dadaDeBajaPor()
    {
        return $this->belongsTo(User::class, 'baja_por_id');
    }

    public function scopeDisponibles($query)
    {
        return $query->where('estado_inventario', 'disponible')
                     ->where('stock_disponible', '>', 0);
    }

    public function scopeDadasDeBaja($query)
    {
        return $query->where('estado_inventario', 'baja');
    }

    public function prestar(int $cantidad = 1): bool
    {
        if ($this->estado_inventario !== 'disponible' || $this->stock_disponible < $cantidad) {
            return false;
        }

        $this->decrement('stock_disponible', $cantidad);
        return true;
    }

    public function devolver(int $cantidad = 1): void
    {
        $this->increment('stock_disponible', $cantidad);
    }
}