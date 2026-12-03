<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ordenes_reparacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehiculo_id')->constrained()->restrictOnDelete();
            $table->foreignId('tecnico_id')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->text('falla_reportada');
            $table->text('diagnostico')->nullable();
            $table->text('trabajos_realizados')->nullable();
            $table->decimal('costo_mano_obra', 10, 2)->default(0);
            $table->decimal('costo_total', 10, 2)->default(0);
            $table->enum('estado', ['pendiente', 'en_reparacion', 'finalizada', 'entregada'])
                ->default('pendiente');
            $table->timestamps();

            $table->index(['vehiculo_id', 'estado']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordenes_reparacion');
    }
};
