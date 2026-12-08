<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('orden_servicios')) {
            Schema::table('orden_servicios', function (Blueprint $table) {
                if (!Schema::hasColumn('orden_servicios', 'diagnostico')) {
                    $table->text('diagnostico')->nullable()->after('falla_reportada');
                }
                if (!Schema::hasColumn('orden_servicios', 'prioridad')) {
                    $table->string('prioridad', 20)->default('NORMAL')->after('tipo_servicio');
                }
                if (!Schema::hasColumn('orden_servicios', 'observaciones_taller')) {
                    $table->text('observaciones_taller')->nullable();
                }
                if (!Schema::hasColumn('orden_servicios', 'fotos_diagnostico')) {
                    $table->json('fotos_diagnostico')->nullable();
                }
                if (!Schema::hasColumn('orden_servicios', 'descuento_porcentaje')) {
                    $table->decimal('descuento_porcentaje', 5, 2)->default(0);
                }
                if (!Schema::hasColumn('orden_servicios', 'descuento_monto')) {
                    $table->decimal('descuento_monto', 10, 2)->default(0);
                }
            });

            if (DB::getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE orden_servicios MODIFY COLUMN tipo_servicio VARCHAR(40) NOT NULL DEFAULT 'Diagnostico'");
                DB::statement("ALTER TABLE orden_servicios MODIFY COLUMN estado VARCHAR(40) NOT NULL DEFAULT 'Recibido'");
            }
        }

        if (Schema::hasTable('solicitudes_repuestos') && DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE solicitudes_repuestos MODIFY COLUMN estado VARCHAR(40) NOT NULL DEFAULT 'PENDIENTE'");
        }

        if (!Schema::hasTable('prestamos_herramientas')) {
            Schema::create('prestamos_herramientas', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('orden_id')->nullable();
                $table->unsignedBigInteger('item_id');
                $table->unsignedBigInteger('tecnico_id');
                $table->integer('cantidad')->default(1);
                $table->string('estado', 40)->default('PENDIENTE_ADMIN');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('garantias')) {
            Schema::create('garantias', function (Blueprint $table) {
                $table->id();
                $table->string('folio', 50)->unique();
                $table->unsignedBigInteger('orden_id');
                $table->unsignedBigInteger('cliente_id')->nullable();
                $table->unsignedBigInteger('equipo_id')->nullable();
                $table->integer('dias_garantia')->default(30);
                $table->date('fecha_inicio');
                $table->date('fecha_fin');
                $table->string('estado', 40)->default('ACTIVA');
                $table->text('motivo_reclamo')->nullable();
                $table->text('resolucion')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // No destructivo
    }
};