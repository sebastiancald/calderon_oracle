<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->string('cedula', 20);
            $table->decimal('pago_mensual', 10, 2);
            $table->date('fecha_pago');
            $table->string('direccion_ip', 45)->nullable();
            $table->timestamps();

            $table->foreign('cedula')->references('cedula')->on('clientes')->onDelete('cascade');
            $table->index('cedula');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};

