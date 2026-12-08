<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Mesa extends Model
{
    protected $fillable = ['numero', 'zona', 'capacidad', 'estado', 'activa'];

    protected function casts(): array
    {
        return ['activa' => 'boolean'];
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }

    // Obtener el pedido activo actual en esta mesa
    public function pedidoActivo(): HasOne
    {
        return $this->hasOne(Pedido::class)
            ->whereIn('estado', ['pendiente', 'en_preparacion', 'listo', 'entregado'])
            ->latestOfMany();
    }
}
