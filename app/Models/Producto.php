<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Producto extends Model
{
    protected $fillable = [
        'categoria_id',
        'nombre',
        'descripcion',
        'precio',
        'imagen',
        'disponible',
        'controla_stock',
        'stock_actual',
        'stock_minimo',
    ];

    protected function casts(): array
    {
        return [
            'precio'         => 'decimal:2',
            'disponible'     => 'boolean',
            'controla_stock' => 'boolean',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function getImagenUrlAttribute(): string
    {
        if ($this->imagen && Storage::disk('public')->exists($this->imagen)) {
            return Storage::url($this->imagen);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->nombre) . '&background=1e293b&color=f59e0b&size=256';
    }

    public function getStockBajoAttribute(): bool
    {
        return $this->controla_stock && $this->stock_actual <= $this->stock_minimo;
    }
}
