<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class, 'user_id');
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'user_id');
    }

    public function novedadesLimpieza(): HasMany
    {
        return $this->hasMany(NovedadLimpieza::class, 'user_id');
    }

    /**
     * Comprueba si el usuario tiene un rol o un conjunto de roles.
     *
     * @param string|array $roles
     * @return bool
     */
    public function hasRole(string|array $roles): bool
    {
        if (!$this->rol) {
            return false;
        }

        if (is_array($roles)) {
            return in_array($this->rol->nombre, $roles);
        }

        return $this->rol->nombre === $roles;
    }

    public function esAdmin(): bool
    {
        return $this->hasRole('Administrador');
    }

    public function esCajero(): bool
    {
        return $this->hasRole('Cajero');
    }

    public function esMozo(): bool
    {
        return $this->hasRole('Mozo');
    }

    public function esCocina(): bool
    {
        return $this->hasRole('Cocina');
    }

    public function esLimpieza(): bool
    {
        return $this->hasRole('Limpieza');
    }
}
