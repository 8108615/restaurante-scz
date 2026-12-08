<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->string('numero_ticket')->unique(); // Ej: TCK-00001
            $table->foreignId('pedido_id')->constrained('pedidos');
            $table->foreignId('caja_id')->constrained('cajas');
            $table->foreignId('user_id')->constrained('users'); // Cajero que cobró
            $table->string('cliente_razon_social')->default('SIN NOMBRE');
            $table->string('cliente_nit_ci')->default('0');
            $table->enum('metodo_pago', ['efectivo', 'qr', 'tarjeta', 'mixto'])->default('efectivo');
            $table->decimal('total', 10, 2);
            $table->decimal('monto_recibido', 10, 2)->default(0);
            $table->decimal('cambio', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
