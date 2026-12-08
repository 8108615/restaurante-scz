<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesas', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique(); // Ej: Mesa 01, Terraza 01
            $table->string('zona')->default('Salón Principal'); // Salón Principal, Terraza, VIP
            $table->integer('capacidad')->default(4);
            $table->enum('estado', ['libre', 'ocupada', 'por_pagar'])->default('libre');
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesas');
    }
};