<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('egreso_cajas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caja_id')->constrained('cajas')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->string('concepto'); // Ej: Compra de hielo, carbón, limones
            $table->decimal('monto', 10, 2);
            $table->string('comprobante')->nullable(); // Nro recibo o nota
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('egreso_cajas');
    }
};