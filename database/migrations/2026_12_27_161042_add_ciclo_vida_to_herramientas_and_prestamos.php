<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('herramientas', function (Blueprint $table) {
            $table->enum('tipo', ['consumible', 'herramienta'])->default('herramienta')->after('numero_serie');
            $table->enum('estado_inventario', ['disponible', 'prestada', 'baja'])->default('disponible')->after('tipo');
            $table->enum('nivel_actual', ['lleno', 'medio', 'vacio', 'bueno', 'desgaste', 'danada'])->default('bueno')->after('estado_inventario');
            $table->text('motivo_baja')->nullable()->after('stock_disponible');
            $table->foreignId('baja_por_id')->nullable()->after('motivo_baja')->constrained('users')->nullOnDelete();
            $table->timestamp('fecha_baja')->nullable()->after('baja_por_id');
        });

        Schema::table('prestamo_herramientas', function (Blueprint $table) {
            $table->enum('estado_entrega', ['lleno', 'medio', 'vacio', 'bueno', 'desgaste', 'danada'])->nullable()->after('estado_prestamo');
            $table->enum('estado_devolucion', ['lleno', 'medio', 'vacio', 'bueno', 'desgaste', 'danada'])->nullable()->after('estado_entrega');
            $table->text('observaciones')->nullable()->after('estado_devolucion');
        });
    }

    public function down(): void
    {
        Schema::table('prestamo_herramientas', function (Blueprint $table) {
            $table->dropColumn(['estado_entrega', 'estado_devolucion', 'observaciones']);
        });

        Schema::table('herramientas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('baja_por_id');
            $table->dropColumn(['tipo', 'estado_inventario', 'nivel_actual', 'motivo_baja', 'fecha_baja']);
        });
    }
};