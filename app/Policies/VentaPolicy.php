<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Venta;

class VentaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['Administrador', 'Cajero']);
    }

    public function view(User $user, Venta $venta): bool
    {
        return $user->hasRole(['Administrador', 'Cajero']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['Administrador', 'Cajero']);
    }
}
