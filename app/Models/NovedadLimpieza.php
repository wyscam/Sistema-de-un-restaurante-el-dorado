<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NovedadLimpieza extends Model
{
    use HasFactory;

    protected $table = 'novedades_limpieza';

    protected $fillable = [
        'user_id',
        'mesa_id',
        'tipo',
        'descripcion',
        'resuelto',
    ];

    protected $casts = [
        'resuelto' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function mesa(): BelongsTo
    {
        return $this->belongsTo(Mesa::class, 'mesa_id');
    }
}
