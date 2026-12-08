<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Venta extends Model
{
    protected $fillable = [
        'numero_ticket',
        'pedido_id',
        'caja_id',
        'user_id',
        'cliente_razon_social',
        'cliente_nit_ci',
        'metodo_pago',
        'total',
        'monto_recibido',
        'cambio',
    ];

    protected function casts(): array
    {
        return [
            'total'          => 'decimal:2',
            'monto_recibido' => 'decimal:2',
            'cambio'         => 'decimal:2',
        ];
    }

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class);
    }

    public function caja(): BelongsTo
    {
        return $this->belongsTo(Caja::class);
    }

    public function cajero(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
