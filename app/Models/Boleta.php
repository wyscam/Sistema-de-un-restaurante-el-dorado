<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Boleta extends Model
{
    use HasFactory;

    protected $table = 'boletas';

    protected $fillable = [
        'venta_id',
        'serie',
        'numero',
        'fecha',
    ];

    protected $casts = [
        'fecha' => 'datetime',
    ];

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }

    public function getNumeroCompletoAttribute(): string
    {
        return "{$this->serie}-" . str_pad($this->numero, 6, '0', STR_PAD_LEFT);
    }
}
