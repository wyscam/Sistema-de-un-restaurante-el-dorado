<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mesa extends Model
{
    use HasFactory;

    protected $table = 'mesas';

    protected $fillable = [
        'numero',
        'capacidad',
        'estado',
    ];

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class, 'mesa_id');
    }

    public function novedadesLimpieza(): HasMany
    {
        return $this->hasMany(NovedadLimpieza::class, 'mesa_id');
    }

    public function pedidoActivo()
    {
        return $this->pedidos()
            ->whereIn('estado', ['Pendiente', 'En preparación', 'Listo', 'Entregado'])
            ->latest()
            ->first();
    }

    public function isDisponible(): bool
    {
        return $this->estado === 'Disponible';
    }
}
