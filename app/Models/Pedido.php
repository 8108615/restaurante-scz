<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pedido extends Model
{
    protected $fillable = [
        'codigo',
        'mesa_id',
        'user_id',
        'tipo',
        'cliente_nombre',
        'total',
        'estado',
        'observaciones',
    ];

    protected function casts(): array
    {
        return ['total' => 'decimal:2'];
    }

    public function mesa(): BelongsTo
    {
        return $this->belongsTo(Mesa::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetallePedido::class);
    }
    
    public function venta(): HasOne
    {
        return $this->hasOne(Venta::class);
    }
}
