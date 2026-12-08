<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Caja extends Model
{
    protected $fillable = [
        'user_id',
        'monto_inicial',
        'monto_final',
        'total_ventas',
        'estado',
        'fecha_apertura',
        'fecha_cierre',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'monto_inicial'  => 'decimal:2',
            'monto_final'    => 'decimal:2',
            'total_ventas'   => 'decimal:2',
            'fecha_apertura' => 'datetime',
            'fecha_cierre'   => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class);
    }
    public function egresos(): HasMany
    {
        return $this->hasMany(EgresoCaja::class);
    }

    public function getTotalEgresosAttribute(): float
    {
        return (float) $this->egresos()->sum('monto');
    }
}
